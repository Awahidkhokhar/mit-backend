<?php

namespace App\Services;

use App\Repositories\Contracts\AttendanceRepositoryInterface;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    private array $duplicateAttendance = [];

    public function __construct(
        private AttendanceRepositoryInterface $attendanceRepository
    ) {}

    public function getDuplicateAttendance(): array
    {
        return $this->duplicateAttendance;
    }

    public function createAttendanceInBulk(array $attendances)
    {
        DB::beginTransaction();

        try {
            $data = [];

            foreach ($attendances as $attendance) {
                $exists = $this->attendanceRepository->findByStudentAndSubject(
                    (int) $attendance['student_id'],
                    (int) $attendance['subject_id'],
                    (string) $attendance['attendance_date'],
                    (string) $attendance['lecture_type']
                );

                if ($exists) {
                    // Store duplicates separately if needed
                    $this->duplicateAttendance[$attendance['student_id']] = [
                        $attendance['student_id'],
                        (int) $attendance['subject_id'],
                        (string) $attendance['attendance_date'],
                        (string) $attendance['lecture_type'],
                    ];

                    continue; // skip this attendance
                }

                $data[] = [
                    'student_id' => $attendance['student_id'],
                    'batch_id' => $attendance['batch_id'],
                    'subject_id' => $attendance['subject_id'],
                    'status' => $attendance['status'],
                    'attendance_date' => $attendance['attendance_date'],
                    'start_time' => $attendance['start_time'],
                    'end_time' => $attendance['end_time'],
                    'lecture_type' => $attendance['lecture_type'],
                    'duration' => $attendance['duration'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (! empty($data)) {
                $this->attendanceRepository->bulkInsert($data);
            }

            DB::commit();

            return true;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
