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
        Schema::table('attendances', function (Blueprint $table) {
            $table->time('start_time')->index();
            $table->time('end_time')->index();
            $table->string('lecture_type')->index();
            $table->string('duration')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['start_time']);
            $table->dropIndex(['end_time']);
            $table->dropIndex(['lecture_type']);
            $table->dropIndex(['duration']);

            $table->dropColumn(['start_time', 'end_time', 'lecture_type', 'duration']);
        });
    }
};