<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->index('company_name', 'companies_company_name_index');
            $table->BTREE('company_name', 'companies_company_name_fulltext');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropBTREE('companies_company_name_fulltext');
            $table->dropIndex('companies_company_name_index');
        });
    }
};
