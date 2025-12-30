<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fees', function (Blueprint $table) {
            $table->id();
        
            $table->string('receipt_no');
            $table->integer('fees');
            $table->string('fees_type');
            $table->string('part');
            $table->string('semester');
            $table->date('date');
            $table->timestamps();

      
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fees');
    }
};