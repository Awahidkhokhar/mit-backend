<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Batch\CreateBatch;
use App\Http\Requests\Batch\DeleteBatch;
use App\Http\Requests\Batch\UpdateBatch;
use App\Http\Resources\Batches\BatchResource;
use App\Models\Program;
use App\Repositories\Contracts\BatchRepositoryInterface;
use App\Repositories\Traits\Pagination;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    use Pagination;

    public function __construct(
        private BatchRepositoryInterface $batchRepository
    ) {}

    public function index(Request $request)
    {
        try {
            $batches = $this->batchRepository->findBy($request->get('per_page', 10));

            return response()->json([
                'data' => BatchResource::collection($batches),
                'pagination' => $this->pagination($batches),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve batches.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Route model binding
    public function getBatchesByProgramId(Program $program)
    {
        try {
            // dd($program->batches()); // LazyLoading

            $program->load('batches');

            return response()->json([
                'data' => BatchResource::collection($program?->batches ?? []),
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve batches.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(CreateBatch $request)
    {

        try {
            $batch = $this->batchRepository->create($request->validated());

            return response()->json([
                'message' => 'Batch saved successfully!',
                'data' => $batch,
            ], 201);

        } catch (QueryException $e) {
            if ($e->errorInfo[1] == 1062) {
                return response()->json([
                    'message' => 'This batch already exists',
                    'error' => 'This batch already exists!',
                ], 422);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save batch.',
                'error' => $e->getMessage(),
            ], 500);
        }

    }

    public function edit(int $id)
    {
        try {
            $batch = $this->batchRepository->find($id);

            return response()->json([
                'data' => new BatchResource($batch),
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve batch.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(int $id, UpdateBatch $request)
    {
        try {
            $batch = $this->batchRepository->update($id, $request->validated());

            return response()->json([
                'message' => 'Batch updated successfully!',
                'data' => new BatchResource($batch),
            ], 200);

        } catch (QueryException $e) {
            if ($e->errorInfo[1] == 1062) {
                return response()->json([
                    'message' => 'This batch already exists',
                    'error' => 'This batch already exists!',
                ], 422);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to update batch.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete(DeleteBatch $request)
    {
        try {
            $this->batchRepository->delete($request->get('ids'));

            return response()->json([
                'message' => 'Batch deleted successfully!',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to delete batch.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
