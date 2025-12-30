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
        Schema::create('batch_subjects', function (Blueprint $table) {
            $table->id();
              
                $table->unsignedBigInteger('batch_id');
                $table->unsignedBigInteger('subject_id');

                $table->index('batch_id');
                $table->enum('part', ['I', 'II', "III",'IV']);

                $table->unique(['batch_id', 'subject_id', 'semester']);
                $table->enum('semester',['I','II']);

                $table->foreign('batch_id')->references('id')->on('batches')->cascadeOnDelete();
                $table->foreign('subject_id')->references('id')->on('subjects')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_subjects');
    }
};