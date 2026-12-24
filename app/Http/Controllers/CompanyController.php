<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    private const RESULT_LIMIT = 20;

    public function index()
    {
        return view('companies.index');
    }

    public function suggestions(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        if (mb_strlen($search) < 2 || mb_strlen($search) > 150) {
            return response()->json([]);
        }

        $columns = [
            'id',
            'cin',
            'company_name',
            'registration_date',
            'company_category',
            'company_class',
            'listing_status',
            'authorized_capital',
            'paidup_capital',
            'company_roc',
            'company_address',
            'pin_code',
            'company_state',
            'company_status',
            'company_sub_category',
            'industrial_classification',
        ];

        $query = Company::query()->select($columns);

        if ($this->looksLikeCin($search)) {
            $cin = str_replace(['%', '_'], '', $search);

            $companies = $query
                ->where('cin', 'like', $cin . '%')
                ->orderBy('cin')
                ->limit(self::RESULT_LIMIT)
                ->get();

            return response()->json($companies);
        }

        $boolean = $this->toBooleanQuery($search);

        if ($boolean === '') {
            $prefix = str_replace(['%', '_'], '', $search);

            $companies = $query
                ->where('company_name', 'like', $prefix . '%')
                ->orderBy('company_name')
                ->limit(self::RESULT_LIMIT)
                ->get();

            return response()->json($companies);
        }

        $companies = $query
            ->whereRaw(
                'MATCH(company_name) AGAINST (? IN BOOLEAN MODE)',
                [$boolean]
            )
            ->orderByRaw(
                'MATCH(company_name) AGAINST (? IN BOOLEAN MODE) DESC',
                [$boolean]
            )
            ->limit(self::RESULT_LIMIT)
            ->get();

        return response()->json($companies);
    }

    private function looksLikeCin(string $search): bool
    {
        return (bool) preg_match('/^[A-Za-z][0-9][A-Za-z0-9]*$/', $search);
    }

    private function toBooleanQuery(string $search): string
    {
        $search = preg_replace('/[+\-><()\~*"@]+/', ' ', $search) ?? '';
        $words = preg_split('/\s+/', trim($search), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $parts = [];

        foreach ($words as $word) {
            if (mb_strlen($word) < 4) {
                continue;
            }

            $parts[] = '+' . $word . '*';
        }

        return implode(' ', $parts);
    }
}
