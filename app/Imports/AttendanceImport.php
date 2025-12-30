<?php

namespace App\Imports;

use App\Models\Student;
use App\Services\AttendanceService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AttendanceImport implements ToCollection, WithHeadingRow
{
    public function __construct(
        private AttendanceService $attendanceService,
        private int $batchId,
        private int $subjectId,
        private string $attendanceDate,
        private string $startTime,
        private string $endTime,
        private string $lectureType,
        private string $duration
    ) {}

    public function collection(Collection $rows)
    {
        $attendanceData = [];

        foreach ($rows as $row) {

            $attendanceData[] = [
                'student_id' => $row['id'],
                'batch_id' => $this->batchId,
                'subject_id' => $this->subjectId,
                'status' => $row['status'],
                'attendance_date' => $this->attendanceDate,
                'start_time' => $this->startTime,
                'end_time' => $this->endTime,
                'lecture_type' => $this->lectureType,
                'duration' => $this->duration,
            ];
        }

        if (! empty($attendanceData)) {
            $this->attendanceService->createAttendanceInBulk($attendanceData);
        }
    }
}