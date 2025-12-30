<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // Foreign Keys
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('batch_id');

            // Student Personal Info
            $table->string('photos');
            $table->string('name');
            $table->string('father_name');

            // Indexed Fields
            $table->string('cnic')->index();
            $table->string('roll_no')->index();

            // Contact Info
            $table->string('mobile');
            $table->string('parent_mobile');
            $table->string('email')->index();

            // Dates
            $table->date('date_of_birth');
            $table->date('admission_date');

            // Fees
            $table->decimal('admission_fees', 10, 2);
            $table->decimal('semester_fees', 10, 2);

            // ⭐ New Added Fields
            $table->string('admission_fees_reason')->nullable();
            $table->string('semester_fees_reason')->nullable();

          
            // FK Constraints
            $table->foreign('program_id')
                ->references('id')
                ->on('programs')
                ->onDelete('cascade');

            $table->foreign('batch_id')
                ->references('id')
                ->on('batches')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};