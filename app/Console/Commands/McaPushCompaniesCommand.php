<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Portable command for the other Laravel PC that owns the local `companies` table.
 * Copy into app/Console/Commands and add config/mca_push.php (see scripts/mca-push/README.md).
 *
 * Plain `php artisan mca:push` asks the server for the resume cursor and continues
 * a running batch automatically (no --resume required).
 */
class McaPushCompaniesCommand extends Command
{
    protected $signature = 'mca:push
        {--chunk= : Rows per HTTP batch (default from config, max 500)}
        {--resume : Alias of auto-resume (kept for compatibility)}
        {--from-id= : Force start after this local companies.id}
        {--batch-id= : Force this server batch_id}
        {--skip-finish : Do not call batch/finish}
        {--dry-run : Resolve cursor and count rows only; do not POST}';

    protected $description = 'Push local companies table to PrivateDeals MCA batch API (auto-resumes running batch)';

    public function handle(): int
    {
        $baseUrl = (string) config('mca_push.base_url');
        $token = (string) config('mca_push.token');
        $table = (string) config('mca_push.table', 'companies');
        $chunk = (int) ($this->option('chunk') ?: config('mca_push.chunk', 400));
        $timeout = (int) config('mca_push.timeout', 120);
        $retries = (int) config('mca_push.retries', 3);

        if ($chunk < 1 || $chunk > 500) {
            $this->error('chunk must be between 1 and 500.');

            return self::FAILURE;
        }

        if ($token === '' && ! $this->option('dry-run')) {
            $this->error('Set MCA_PUSH_TOKEN in .env');

            return self::FAILURE;
        }

        if (! Schema::hasTable($table)) {
            $this->error("Local table `{$table}` not found.");

            return self::FAILURE;
        }

        $progressPath = $this->progressPath();
        $saved = $this->readProgress($progressPath);

        $fromId = 0;
        $batchId = trim((string) ($this->option('batch-id') ?: ''));
        $resumed = false;
        $priorChunks = 0;
        $priorImported = 0;
        $priorUpdated = 0;
        $priorSkipped = 0;
        $priorWarnings = 0;

        $forcedFromId = $this->option('from-id') !== null && $this->option('from-id') !== '';
        if ($forcedFromId) {
            $fromId = (int) $this->option('from-id');
        }

        // Server status is source of truth unless overrides were passed.
        if ($batchId === '' && ! $forcedFromId) {
            $status = $this->fetchPushStatus($baseUrl, $token, $timeout, $retries);
            if ($status === null) {
                if ($saved !== null && ($saved['status'] ?? '') === 'running') {
                    $this->warn('Server status unavailable; falling back to local progress.json');
                    $batchId = (string) ($saved['batch_id'] ?? '');
                    $fromId = (int) ($saved['last_id'] ?? 0);
                    $resumed = $batchId !== '';
                    $priorChunks = (int) ($saved['chunks'] ?? 0);
                    $priorImported = (int) ($saved['imported'] ?? 0);
                    $priorUpdated = (int) ($saved['updated'] ?? 0);
                    $priorSkipped = (int) ($saved['skipped'] ?? 0);
                    $priorWarnings = (int) ($saved['warnings'] ?? 0);
                } else {
                    $this->warn('Server status unavailable; starting a new batch from id 0.');
                }
            } else {
                $serverStatus = (string) ($status['status'] ?? 'none');
                if ($serverStatus === 'running' && ! empty($status['batch_id'])) {
                    $batchId = (string) $status['batch_id'];
                    $resumed = true;
                    $priorImported = (int) ($status['imported'] ?? 0);
                    $priorUpdated = (int) ($status['updated'] ?? 0);
                    $priorSkipped = (int) ($status['skipped'] ?? 0);
                    $priorWarnings = (int) ($status['warnings'] ?? 0);

                    if (isset($status['last_source_id']) && $status['last_source_id'] !== null) {
                        $fromId = (int) $status['last_source_id'];
                        $this->info("Auto-resume from server last_source_id={$fromId} batch_id={$batchId}");
                    } else {
                        $received = (int) ($status['received'] ?? 0);
                        $fromId = $this->localIdAtReceivedOffset($table, $received);
                        $this->info("Auto-resume via received={$received} → local from_id={$fromId} batch_id={$batchId}");
                    }
                } else {
                    $this->info('No running server batch (status='.$serverStatus.'); starting a new batch from id 0.');
                }
            }
        } elseif ($batchId !== '' && ! $forcedFromId) {
            // Forced batch-id: still ask status for that batch when possible.
            $status = $this->fetchPushStatus($baseUrl, $token, $timeout, $retries, $batchId);
            if ($status !== null && isset($status['last_source_id']) && $status['last_source_id'] !== null) {
                $fromId = (int) $status['last_source_id'];
                $resumed = true;
            } elseif ($status !== null) {
                $fromId = $this->localIdAtReceivedOffset($table, (int) ($status['received'] ?? 0));
                $resumed = true;
            }
        }

        if ($batchId === '') {
            $batchId = (string) Str::uuid();
        }

        // --resume alone: if we somehow still have from_id 0 and local progress, prefer local.
        if ($this->option('resume') && ! $forcedFromId && $fromId === 0 && $saved !== null && ($saved['status'] ?? '') === 'running') {
            if ($batchId === '' || $batchId === (string) ($saved['batch_id'] ?? '')) {
                $batchId = (string) ($saved['batch_id'] ?? $batchId);
                $fromId = (int) ($saved['last_id'] ?? 0);
                $resumed = true;
                $priorChunks = (int) ($saved['chunks'] ?? 0);
                $priorImported = (int) ($saved['imported'] ?? 0);
                $priorUpdated = (int) ($saved['updated'] ?? 0);
                $priorSkipped = (int) ($saved['skipped'] ?? 0);
                $priorWarnings = (int) ($saved['warnings'] ?? 0);
            }
        }

        $total = (int) DB::table($table)->count();
        $remaining = (int) DB::table($table)->where('id', '>', $fromId)->count();
        $this->info(sprintf(
            'batch_id=%s source_rows=%d remaining_after_id=%d from_id=%d chunk=%d resumed=%s url=%s',
            $batchId,
            $total,
            $remaining,
            $fromId,
            $chunk,
            $resumed ? 'yes' : 'no',
            $baseUrl
        ));

        if ($this->option('dry-run')) {
            $this->warn('Dry run only.');

            return self::SUCCESS;
        }

        $summary = [
            'batch_id' => $batchId,
            'source_rows' => $total,
            'from_id' => $fromId,
            'last_id' => $fromId,
            'status' => 'running',
            'chunks' => $priorChunks,
            'imported' => $priorImported,
            'updated' => $priorUpdated,
            'skipped' => $priorSkipped,
            'warnings' => $priorWarnings,
            'http_errors' => 0,
        ];

        $this->writeProgress($progressPath, $summary);

        $columns = [
            'id',
            'cin',
            'company_name',
            'registration_date',
            'company_address',
            'pin_code',
            'company_state',
            'company_class',
            'company_category',
            'company_sub_category',
            'listing_status',
            'company_status',
            'company_roc',
            'authorized_capital',
            'paidup_capital',
            'industrial_classification',
        ];

        $query = DB::table($table)->orderBy('id')->select($columns);
        if ($fromId > 0) {
            $query->where('id', '>', $fromId);
        }

        $query->chunkById($chunk, function ($rows) use (
            $baseUrl,
            $token,
            $timeout,
            $retries,
            $batchId,
            $progressPath,
            &$summary
        ) {
            $payloadRows = [];
            $lastId = $summary['last_id'];
            foreach ($rows as $row) {
                $arr = (array) $row;
                $rowId = (int) ($arr['id'] ?? 0);
                if ($rowId > 0) {
                    $lastId = $rowId;
                }
                $arr['source_id'] = $rowId > 0 ? $rowId : null;
                $payloadRows[] = $arr;
            }

            $response = $this->requestWithRetry(
                'POST',
                $baseUrl.'/api/internal/mca-companies/batch',
                $token,
                [
                    'batch_id' => $batchId,
                    'mode' => 'refresh',
                    'last_source_id' => $lastId,
                    'rows' => $payloadRows,
                ],
                $timeout,
                $retries
            );

            $summary['chunks']++;
            if ($response === null) {
                $summary['http_errors']++;
                $this->writeProgress($progressPath, $summary);
                $this->error("Chunk {$summary['chunks']} failed after retries. Re-run: php artisan mca:push");

                return false;
            }

            $data = $response['data'] ?? [];
            $summary['imported'] += (int) ($data['imported'] ?? 0);
            $summary['updated'] += (int) ($data['updated'] ?? 0);
            $summary['skipped'] += (int) ($data['skipped'] ?? 0);
            $summary['warnings'] += (int) ($data['warnings'] ?? 0);
            if (isset($data['last_source_id']) && $data['last_source_id'] !== null) {
                $summary['last_id'] = (int) $data['last_source_id'];
            } else {
                $summary['last_id'] = $lastId;
            }
            $this->writeProgress($progressPath, $summary);

            $this->line(sprintf(
                'chunk %d: last_id=%d received=%d imported=%d updated=%d skipped=%d warnings=%d',
                $summary['chunks'],
                $summary['last_id'],
                (int) ($data['received'] ?? count($payloadRows)),
                (int) ($data['imported'] ?? 0),
                (int) ($data['updated'] ?? 0),
                (int) ($data['skipped'] ?? 0),
                (int) ($data['warnings'] ?? 0)
            ));

            return true;
        });

        if ($summary['http_errors'] > 0) {
            $this->error('Aborting finish because one or more chunks failed. Re-run php artisan mca:push to continue.');
            $this->writeLocalSummary($summary);

            return self::FAILURE;
        }

        if (! $this->option('skip-finish')) {
            $finish = $this->requestWithRetry(
                'POST',
                $baseUrl.'/api/internal/mca-companies/batch/finish',
                $token,
                ['batch_id' => $batchId],
                $timeout,
                $retries
            );
            if ($finish === null) {
                $this->error('Finish call failed. Progress kept — re-run php artisan mca:push after fixing the error (or finish with --batch-id).');
                $this->writeLocalSummary($summary);

                return self::FAILURE;
            }
            $summary['finish'] = $finish['data'] ?? $finish;
            $this->info('Finish OK. Server backup/report written.');
        }

        $summary['status'] = 'finished';
        $this->writeProgress($progressPath, $summary);

        $path = $this->writeLocalSummary($summary);
        $this->info("Local summary: {$path}");

        return self::SUCCESS;
    }

    /**
     * Map server `received` count to the local companies.id at that sequential position.
     */
    private function localIdAtReceivedOffset(string $table, int $received): int
    {
        if ($received <= 0) {
            return 0;
        }

        $id = DB::table($table)
            ->orderBy('id')
            ->offset($received - 1)
            ->limit(1)
            ->value('id');

        return $id !== null ? (int) $id : 0;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function fetchPushStatus(
        string $baseUrl,
        string $token,
        int $timeout,
        int $retries,
        ?string $batchId = null
    ): ?array {
        $url = $baseUrl.'/api/internal/mca-companies/batch/status';
        if ($batchId !== null && $batchId !== '') {
            $url .= '?batch_id='.urlencode($batchId);
        }

        $json = $this->requestWithRetry('GET', $url, $token, null, $timeout, $retries);
        if ($json === null) {
            return null;
        }

        $data = $json['data'] ?? null;

        return is_array($data) ? $data : null;
    }

    /**
     * @param  array<string, mixed>|null  $body
     * @return array<string, mixed>|null
     */
    private function requestWithRetry(
        string $method,
        string $url,
        string $token,
        ?array $body,
        int $timeout,
        int $retries
    ): ?array {
        $attempt = 0;
        while ($attempt < $retries) {
            $attempt++;
            try {
                $pending = Http::timeout($timeout)
                    ->withHeaders([
                        'X-AUTH-TOKEN' => $token,
                        'Accept' => 'application/json',
                        'Origin' => 'https://mca-push.local',
                    ]);

                $response = strtoupper($method) === 'GET'
                    ? $pending->get($url)
                    : $pending->post($url, $body ?? []);

                if ($response->successful()) {
                    $json = $response->json();
                    if (is_array($json) && (int) ($json['status'] ?? 0) === 1) {
                        return $json;
                    }
                    $this->warn('API status 0: '.($json['message'] ?? $response->body()));

                    return null;
                }

                $this->warn("HTTP {$response->status()} attempt {$attempt}: ".$response->body());
            } catch (\Throwable $e) {
                $this->warn("Attempt {$attempt} exception: ".$e->getMessage());
            }

            usleep(500000 * $attempt);
        }

        return null;
    }

    private function progressPath(): string
    {
        return storage_path('app/mca-push'.DIRECTORY_SEPARATOR.'progress.json');
    }

    /**
     * @return array<string, mixed>|null
     */
    private function readProgress(string $path): ?array
    {
        if (! is_file($path)) {
            return null;
        }

        $json = json_decode((string) file_get_contents($path), true);

        return is_array($json) ? $json : null;
    }

    /**
     * @param  array<string, mixed>  $summary
     */
    private function writeProgress(string $path, array $summary): void
    {
        $dir = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($path, json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * @param  array<string, mixed>  $summary
     */
    private function writeLocalSummary(array $summary): string
    {
        $dir = storage_path('app/mca-push');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $path = $dir.DIRECTORY_SEPARATOR.'summary-'.$summary['batch_id'].'.json';
        file_put_contents($path, json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $path;
    }
}
