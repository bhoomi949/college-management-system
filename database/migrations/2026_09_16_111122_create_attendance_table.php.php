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
        Schema::create('attendance', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Student ID - Foreign Key
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->onDelete('cascade');

            // Attendance Date
            $table->date('attendance_date');

            // Attendance Status
            $table->enum('status', ['Present', 'Absent']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};