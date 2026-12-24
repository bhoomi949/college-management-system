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
    Schema::create('fees', function (Blueprint $table) {

        $table->id();

        // Student se connection
        $table->foreignId('student_id')
              ->constrained('students')
              ->cascadeOnDelete();

        // Fee type
        $table->string('fee_type');

        // Total fee for this fee type
        $table->decimal('total_amount', 10, 2);

        // Amount paid by student
        $table->decimal('paid_amount', 10, 2)
              ->default(0);

        // Payment date
        $table->date('payment_date')->nullable();

        // Payment method
        $table->string('payment_method')->nullable();

        // Payment status
        $table->string('status')->default('Pending');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fees');
    }
};
