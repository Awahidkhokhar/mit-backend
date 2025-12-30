<?php

namespace App\Repositories;

use App\Models\Attendance;
use App\Repositories\Contracts\AttendanceRepositoryInterface;
use App\Repositories\Traits\Pagination;
use Illuminate\Support\Facades\DB;

class AttendanceRepository implements AttendanceRepositoryInterface
{
    use Pagination;

    public function __construct(private Attendance $model) {}

    public function all()
    {
        return $this->model->all();
    }

    public function findBy(int $perPage = 10)
    {
        return $this->paginate($this->model, $perPage);
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function bulkInsert(array $data): bool
    {
        return $this->model->insert($data);
    }

    public function update(int $id, array $data)
    {
        $attendance = $this->find($id);
        $attendance->update($data);

        return $attendance;
    }

    public function delete(array $ids)
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function exists(int $studentId, int $subjectId, string $date)
    {
        return $this->model
            ->where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('attendance_date', $date)
            ->exists();
    }

    public function findByStudentAndSubject(int $studentId, int $subjectId, string $date, string $lectureType)
    {
        return $this->model
            ->where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('attendance_date', $date)
            ->where('lecture_type', $lectureType)
            ->exists();
    }

    public function findByDateRange(

        string $subjectId,
        string $fromDate,
        string $toDate,
        string $part,
        string $semester,
        string $lectureType,
        int $perPage = 10
    ) {

        return $this->model
            ->select(
                'attendances.student_id',
                'students.name as student_name',

                'students.roll_no as student_rollno',
                DB::raw("SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as present_count"),
                DB::raw("SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as absent_count"),
                DB::raw("SUM(CASE WHEN status = 'L' THEN 1 ELSE 0 END) as leave_count"),
                DB::raw('GROUP_CONCAT(DISTINCT lecture_type) as lecture_types')
            )
            ->join('students', 'students.id', '=', 'attendances.student_id')
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->when($subjectId !== 'all', fn ($q) => $q->where('subject_id', (int) $subjectId))
            ->when($subjectId === 'all', fn ($q) => $q->whereHas('subject', fn ($q2) => $q2->where('semester', $semester)->where('part', $part)))
            ->when(! empty($lectureType), fn ($q) => $q->where('lecture_type', $lectureType))
            ->groupBy('attendances.student_id', 'students.name', 'students.roll_no') // must include in GROUP BY
            ->paginate($perPage);

    }

    public function findByDateRangeAndStudent(
        int $studentId,
        string $subjectId,
        string $fromDate,
        string $toDate,
        string $part,
        string $semester,
        string $lectureType,
        int $perPage = 10
    ) {

        return $this->model
            ->select(
                'attendances.student_id',

                'students.name as student_name',
                'students.roll_no as student_rollno',
                DB::raw("SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as present_count"),
                DB::raw("SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as absent_count"),
                DB::raw("SUM(CASE WHEN status = 'L' THEN 1 ELSE 0 END) as leave_count"),
                DB::raw('GROUP_CONCAT(DISTINCT lecture_type) as lecture_types')
            )
            ->join('students', 'students.id', '=', 'attendances.student_id')
            ->where('attendances.student_id', $studentId)
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->when($subjectId !== 'all', fn ($q) => $q->where('subject_id', (int) $subjectId))
            ->when($subjectId === 'all', fn ($q) => $q->whereHas('subject', fn ($q2) => $q2->where('semester', $semester)->where('part', $part)))
            ->when(! empty($lectureType), fn ($q) => $q->where('lecture_type', $lectureType))
            ->groupBy('attendances.student_id', 'students.name', 'students.roll_no') // must include in GROUP BY
            ->paginate($perPage);

    }
}
