<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {

            // Indexes
            $table->index('program_id');
            $table->index('batch_id');
            $table->index('Photos');
            $table->index('name');
            $table->index('father_name');
            // $table->index('roll_no');
            $table->index('mobile');
            $table->index('parent_mobile');
            $table->index('date_of_birth');
            $table->index('admission_date');
            $table->index('admission_fees');
            $table->index('semester_fees');
            $table->index('admission_fees_reason');
            $table->index('semester_fees_reason');

            // Unique Constraints
            $table->unique('cnic');
            $table->unique('email');
            $table->unique(['batch_id', 'roll_no']); // ensures unique student
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {

            // Drop Unique Constraints
            $table->dropUnique(['cnic']);
            $table->dropUnique(['email']);
            $table->dropUnique(['batch_id','roll_no']);

            // Drop Indexes
            $table->dropIndex(['program_id']);
            $table->dropIndex(['batch_id']);
            $table->dropIndex(['photo']);
            $table->dropIndex(['name']);
            $table->dropIndex(['father_name']);
            $table->dropIndex(['roll_no']);
            $table->dropIndex(['mobile']);
            $table->dropIndex(['parent_mobile']);
            $table->dropIndex(['date_of_birth']);
            $table->dropIndex(['admission_date']);
            $table->dropIndex(['admission_fees']);
            $table->dropIndex(['semester_fees']);
            $table->dropIndex(['admission_fees_reason']);
            $table->dropIndex(['semester_fees_reason']);
        });
    }
};