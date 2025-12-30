<?php

namespace App\Repositories\Contracts;

interface AttendanceRepositoryInterface
{
    public function all();

    public function find(int $id);

    public function findBy(int $perPage = 10);

    public function exists(int $studentId, int $subjectId, string $date);

    public function findByStudentAndSubject(int $studentId, int $subjectId, string $date, string $lectureType);

    public function create(array $data);

    public function update(int $id, array $data);

    public function bulkInsert(array $data);

    public function delete(array $id);

    public function findByDateRange(

        string $subjectId,
        string $fromDate,
        string $toDate,
        string $part,
        string $semester,
        string $lectureType,
        int $perPage = 10
    );

    public function findByDateRangeAndStudent(
        int $studentId,
        string $subjectId,
        string $fromDate,
        string $toDate,
        string $part,
        string $semester,
        string $lectureType,
        int $perPage = 10
    );
}
