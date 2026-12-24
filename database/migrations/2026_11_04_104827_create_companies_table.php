<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('companies', function (Blueprint $table) {
        $table->id();
        $table->string('cin', 25)->unique();
        $table->string('company_name');
        $table->string('registration_date')->nullable();
        $table->string('company_category')->nullable();
        $table->string('company_class')->nullable();
        $table->string('listing_status')->nullable();
        $table->decimal('authorized_capital', 18, 2)->nullable();
        $table->decimal('paidup_capital', 18, 2)->nullable();
        $table->string('company_roc')->nullable();
        $table->text('company_address')->nullable();
        $table->string('pin_code', 15)->nullable();
        $table->string('company_state')->nullable();
        $table->string('company_status')->nullable();
        $table->string('company_sub_category')->nullable();
        $table->string('industrial_classification')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('companies');
}
};
