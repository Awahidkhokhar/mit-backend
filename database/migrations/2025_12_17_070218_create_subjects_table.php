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
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
           // Foreign keys
            $table->unsignedBigInteger('program_id');

            
            $table->string('subject_title');
            $table->unsignedTinyInteger('credit_hour');
            $table->enum('semester', ['I', 'II']);
            $table->enum('part', ['I', 'II', 'III', 'IV']);
           // Indexes 
            $table->index('program_id');
       
            $table->index('subject_title');

             // Prevent duplicate subject in same 
               $table->unique(['program_id', 'subject_title']);
            // Foreign key constraints
           $table->foreign('program_id')->references('id')->on('programs')->cascadeOnDelete();

         
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};