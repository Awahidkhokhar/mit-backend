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
        Schema::create('batches', function (Blueprint $table) {
            $table->id();

            // Foreign key
            $table->unsignedBigInteger('program_id');

            // Batch details
            $table->year('batch_year')->index();     // index for fast year filtering
            $table->enum('shift', ['morning', 'evening'])->index();

            // Name
            $table->string('batch_name');

            // Indexes & Constraints
            $table->unique(['program_id', 'batch_year', 'shift']); // ensures unique batch
            $table->index(['program_id', 'batch_year']); // common query filter
            $table->index(['program_id', 'shift']);      // shift-based queries

            // FK constraint
            $table->foreign('program_id')
                ->references('id')->on('programs')
                ->onDelete('cascade');
            
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};