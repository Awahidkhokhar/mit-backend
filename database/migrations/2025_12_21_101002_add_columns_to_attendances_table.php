<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            // Columns
            $table->foreignId('student_id')->after('id')->constrained()->cascadeOnDelete();
            $table->foreignId('batch_id')->after('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->after('batch_id')->constrained()->cascadeOnDelete();

            $table->enum('status', ['P', 'A', 'L'])->after('subject_id');
            $table->date('attendance_date')->after('status');

            // Unique 
            $table->unique(
                ['student_id', 'subject_id'],
                
            );
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            $table->dropUnique('attendance_unique');

            $table->dropForeign(['student_id']);
            $table->dropForeign(['batch_id']);
            $table->dropForeign(['subject_id']);

            $table->dropColumn([
                'student_id',
                'batch_id',
                'subject_id',
                'status',
                'attendance_date',
            ]);
        });
    }
};