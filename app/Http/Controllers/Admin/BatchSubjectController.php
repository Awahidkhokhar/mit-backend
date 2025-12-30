<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BatchSubject\CreateBatchSubject;
use App\Repositories\Contracts\BatchSubjectRepositoryInterface;
use App\Repositories\Traits\Pagination;
use App\Services\BatchSubjectServce;

class BatchSubjectController extends Controller
{
    use Pagination;

    public function __construct(
        private BatchSubjectRepositoryInterface $batchSubjectRepository
    ) {}

    public function store(CreateBatchSubject $request, BatchSubjectServce $service)
    {
        try {
            $service->createBatchSubjectInBulk($request->validated());

            return response()->json([
                'message' => 'Batch Subject saved successfully!',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save batch Subject.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
