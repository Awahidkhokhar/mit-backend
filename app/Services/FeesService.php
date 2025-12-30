<?php

namespace App\Services;

use App\Repositories\Contracts\FeeRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\DB;

class FeesService
{
    public function __construct(private FeeRepositoryInterface $feeRepository) {}

    public function createFeesInBulk(array $validatedData)
    {

        DB::beginTransaction();

        try {
            $studentId = $validatedData['student_id'];
            $fees = $validatedData['fees'];

            $data = array_map(function ($fee) use ($studentId) {
                return [
                    'student_id' => $studentId,
                    'receipt_no' => $fee['receipt_no'],
                    'fees' => $fee['fees'],
                    'fees_type' => $fee['fees_type'],
                    'part' => $fee['part'],
                    'semester' => $fee['semester'],
                    'date' => $fee['date'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }, $fees);

            $savedFees = $this->feeRepository->bulkInsert($data);

            DB::commit();

            return $savedFees;

        } catch (\Throwable $e) {
            DB::rollBack();

            throw new Exception($e->getMessage());
        }
    }
}
