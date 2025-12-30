<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'student_id',
        'batch_id',
        'subject_id',
        'status',
        'attendance_date',
        'start_time',
        'end_time',
        'lecture_type',
        'duration',

    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
