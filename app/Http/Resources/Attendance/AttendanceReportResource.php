<?php

namespace App\Http\Resources\Attendance;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

            'student_id' => $this->student_id,

            'student_name' => $this->student_name,
            'student_rollno' => $this->student_rollno,
            'number_of_preset' => (int) $this->present_count,
            'number_of_absent' => (int) $this->absent_count,
            'number_of_leaves' => (int) $this->leave_count,
            'lecture_types' => $this->lecture_types,
        ];

    }
}
