<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\CreateStudent;
use App\Http\Requests\Student\DeleteStudent;
use App\Http\Requests\Student\UpdateStudent;
use App\Http\Resources\StudentResource;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Traits\Pagination;
use Symfony\Component\HttpFoundation\Request;

class StudentController extends Controller
{
    use Pagination;

    public function __construct(
        private StudentRepositoryInterface $studentRepository
    ) {}

    public function index(Request $request)
    {
        try {
            $students = $this->studentRepository->findBy($request->get('per_page', 10));

            return response()->json([
                'data' => StudentResource::collection($students),
                'pagination' => $this->pagination($students),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve student.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getStudentsByBatchId(Request $request, int $batchId)
    {
        try {
            $students = $this->studentRepository->findByBatchId($batchId, $request->get('per_page', 10));

            return response()->json([
                'data' => StudentResource::collection($students),
                'pagination' => $this->pagination($students),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve student.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(CreateStudent $request)
    {
        try {
            $validatedData = $request->validated();

            $student = $this->studentRepository->create($validatedData);

            return response()->json([
                'message' => 'Student saved successfully!',
                'data' => new StudentResource($student),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save student.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete(DeleteStudent $request)
    {
        try {
            $this->studentRepository->delete($request->get('ids'));

            return response()->json([
                'message' => 'Student deleted successfully!',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to delete student.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(int $id, UpdateStudent $request)
    {
        try {
            $student = $this->studentRepository->update($id, $request->validated());

            return response()->json([
                'message' => 'Student updated successfully!',
                'data' => new StudentResource($student),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to update Student.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit(int $id)
    {
        try {
            $student = $this->studentRepository->find($id);

            return response()->json([
                'data' => new StudentResource($student),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve student.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
