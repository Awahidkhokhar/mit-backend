<?php

namespace App\Services;

use App\Repositories\Contracts\BatchSubjectRepositoryInterface;
use Illuminate\Support\Facades\DB;

class BatchSubjectServce
{
    public function __construct(
        private BatchSubjectRepositoryInterface $batchSubjectRepository
    ) {}

    public function createBatchSubjectInBulk(array $validatedData)
    {
        DB::beginTransaction();

        try {
            $batchId = $validatedData['batch_id'];
            $rows = $validatedData['rows'];

            $data = array_map(function ($row) use ($batchId) {
                return [
                    'batch_id' => $batchId,
                    'subject_id' => $row['subject_id'],
                    'part' => $row['part'],
                    'semester' => $row['semester'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }, $rows);

            $this->batchSubjectRepository->bulkInsert($data);

            DB::commit();

            return true;

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
