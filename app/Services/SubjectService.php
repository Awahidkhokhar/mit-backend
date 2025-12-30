<?php

namespace App\Services;

use App\Repositories\Contracts\SubjectRepositoryInterface;
use Illuminate\Support\Facades\DB;

class SubjectService
{
    public function __construct(
        private SubjectRepositoryInterface $subjectRepository
    ) {}

    public function createSubjectInBulk(array $validatedData)
    {
        DB::beginTransaction();

        try {
            // ✅ Correct keys
            $programId = $validatedData['program_id'];
            $rows = $validatedData['rows'];

            $data = array_map(function ($subject) use ($programId) {
                return [
                    'program_id' => $programId,
                    'subject_title' => trim($subject['subject_title']),
                    'credit_hour' => $subject['credit_hour'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }, $rows);

            $this->subjectRepository->bulkInsert($data);

            DB::commit();

            return true;

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getSubjects(int $programId, int $batchId, string $part, string $semester)
    {
        return $this->subjectRepository->findByBatchSubjects(
            $programId,
            $batchId,
            $part,
            $semester
        );
    }
}
