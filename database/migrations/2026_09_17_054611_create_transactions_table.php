<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Student who made/received the transaction
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->cascadeOnDelete();

            // Related fee record
            $table->foreignId('fee_id')
                  ->nullable()
                  ->constrained('fees')
                  ->nullOnDelete();

            // Transaction type
            $table->string('transaction_type');

            // Debit and Credit
            $table->decimal('debit', 10, 2)->default(0);
            $table->decimal('credit', 10, 2)->default(0);

            // Payment information
            $table->string('payment_method')->nullable();

            // Date of transaction
            $table->date('transaction_date');

            // Additional information
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};