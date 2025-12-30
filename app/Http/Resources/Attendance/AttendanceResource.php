<?php

namespace App\Http\Resources\Attendance;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'batch_id' => $this->batch_id,
            'subject_id' => $this->subject_id,
            'status' => $this->status,
            'attendance_date' => $this->attendance_date,
            'duration' => $this->duration,
            'lecture_type' => $this->lecture_type,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,

        ];

    }
}
