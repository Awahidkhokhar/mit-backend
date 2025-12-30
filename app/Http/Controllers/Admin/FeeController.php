<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\StudentNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Fee\CreateFee;
use App\Http\Requests\Fee\DeleteFee;
use App\Http\Requests\Fee\UpdateFee;
use App\Http\Resources\Fees\FeeResource;
use App\Http\Resources\StudentResource;
use App\Repositories\Contracts\FeeRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Traits\Pagination;
use App\Services\FeesService;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    use Pagination;

    public function __construct(
        private FeeRepositoryInterface $feeRepository
    ) {}

    public function index(Request $request)
    {
        try {
            $fees = $this->feeRepository->findBy($request->get('per_page', 10));

            return response()->json([
                'data' => FeeResource::collection($fees),
                'pagination' => $this->pagination($fees),
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve Fees',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(CreateFee $request, FeesService $service)
    {
        try {
            $fees = $service->createFeesInBulk($request->validated());

            return response()->json([
                'message' => 'Fees saved successfully!',
                'data' => $fees,
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save fees.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete(DeleteFee $request)
    {
        try {
            $this->feeRepository->delete($request->get('ids'));

            return response()->json([
                'message' => 'delete deleted successfully!',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to delete Fee.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getFeesByStudentRollno(Request $request, StudentRepositoryInterface $studentRepository)
    {
        $request->validate(['rollno' => 'required']);

        try {
            $student = $studentRepository->findByRollno($request->get('rollno'), ['*']);

            if (! $student) {
                throw new StudentNotFoundException('Student not found by rollno '.$request->get('rollno'));
            }

            $fees = $this->feeRepository->findFeesByStudentId($student->id);

            return response()->json([
                'data' => [
                    'studentInfo' => new StudentResource($student),
                    'fees' => FeeResource::collection($fees),
                ],
            ], 200);
        } catch (StudentNotFoundException $e) {
            return response()->json([
                'message' => 'Student not found',
                'error' => $e->getMessage(),
                'data' => [],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve Fees',
                'error' => $e->getMessage(),
                'data' => [],
            ], 500);
        }

    }

    public function update(int $id, UpdateFee $request)
    {
        try {
            $Fee = $this->feeRepository->update($id, $request->validated());

            return response()->json([
                'message' => 'Fee updated successfully!',
                'data' => new FeeResource($Fee),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to update Fee.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit(int $id)
    {
        try {
            $Fee = $this->feeRepository->find($id);

            return response()->json([
                'data' => new FeeResource($Fee),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve Fee.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getFeesByStudentId(int $id)
    {
        try {
            $fees = $this->feeRepository->findFeesByStudentId($id);

            return response()->json([
                'data' => [
                    'fees' => FeeResource::collection($fees),
                ],
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve fees',
                'error' => $e->getMessage(),
                'data' => [],
            ], 500);
        }
    }
}
