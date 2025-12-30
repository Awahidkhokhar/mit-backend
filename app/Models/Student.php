<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = [
        'photos',

        'name',
        'father_name',
        'cnic',
        'roll_no',
        'mobile',
        'parent_mobile',
        'email',

        'date_of_birth',
        'admission_date',
        'admission_fees',
        'semester_fees',
        'admission_fees_reason',
        'semester_fees_reason',
        'program_id',
        'batch_id',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class, 'batch_id', 'id');
    }

    public function program()
    {
        return $this->hasOneThrough(Program::class, Batch::class, 'id', 'id', 'batch_id', 'program_id');
    }
}
