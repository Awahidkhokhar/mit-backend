<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BatchSubject extends Model
{
    protected $fillable = [
        'batch_id',
        'subject_id',
        'part',
        'semester',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function program()
    {
        return $this->hasOneThrough(Program::class, Batch::class, 'id', 'id', 'batch_id', 'program_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id', 'id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
