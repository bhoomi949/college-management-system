<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Company;

class CompanyImportController extends Controller
{
    public function index()
    {
        return view('companies.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:51200',
        ]);

        $file = fopen($request->file('csv_file')->getRealPath(), 'r');

        $headers = fgetcsv($file);

        // Remove BOM and extra spaces from CSV headings.
        $headers = array_map(function ($header) {
            return trim(preg_replace('/^\xEF\xBB\xBF/', '', $header));
        }, $headers);

        $inserted = 0;
        $updated = 0;
        $invalid = 0;

        DB::beginTransaction();

        try {
            while (($row = fgetcsv($file)) !== false) {

                if (count($row) !== count($headers)) {
                    $invalid++;
                    continue;
                }

                $data = array_combine($headers, $row);

                $cin = trim($data['CIN'] ?? '');

                if ($cin === '') {
                    $invalid++;
                    continue;
                }

                $company = Company::updateOrCreate(
                    ['cin' => $cin],
                    [
                        'company_name' => trim($data['Company Name'] ?? ''),
                        'registration_date' => !empty($data['Company Registration Date'])
                            ? date('Y-m-d', strtotime(str_replace('/', '-', $data['Company Registration Date'])))
                            : null,
                        'company_category' => $data['Company Category'] ?? null,
                        'company_class' => $data['Company Class'] ?? null,
                        'listing_status' => $data['Listing Status'] ?? null,
                        'authorized_capital' => is_numeric($data['Authorized Capital'] ?? null)
                            ? $data['Authorized Capital'] : null,
                        'paidup_capital' => is_numeric($data['Paidup Capital'] ?? null)
                            ? $data['Paidup Capital'] : null,
                        'company_roc' => $data['Company ROC'] ?? null,
                        'company_address' => $data['Company Address'] ?? null,
                        'pin_code' => $data['Pin Code'] ?? null,
                        'company_state' => $data['Company State'] ?? null,
                        'company_status' => $data['Company Status'] ?? null,
                        'company_sub_category' => $data['Company Sub Category'] ?? null,
                        'industrial_classification' => $data['Company Industrial Classification'] ?? null,
                    ]
                );

                if ($company->wasRecentlyCreated) {
                    $inserted++;
                } else {
                    $updated++;
                }
            }

            fclose($file);
            DB::commit();

            return back()->with(
                'success',
                "Import complete! Inserted: $inserted, Updated: $updated, Invalid: $invalid"
            );

        } catch (\Throwable $e) {
            DB::rollBack();

            if (is_resource($file)) {
                fclose($file);
            }

            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
}