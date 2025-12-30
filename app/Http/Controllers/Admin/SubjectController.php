<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Subject\CreateSubject;
use App\Http\Requests\Subject\UpdateSubject;
use App\Http\Resources\Subject\SelectSubjectResource;
use App\Http\Resources\Subject\SubjectResource;
use App\Repositories\Contracts\SubjectRepositoryInterface;
use App\Repositories\Traits\Pagination;
use App\Services\SubjectService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SubjectController extends Controller
{
    use Pagination;

    public function __construct(
        private SubjectRepositoryInterface $subjectRepository
    ) {}

    public function index(Request $request)
    {
        try {
            $subjects = $this->subjectRepository->findBy($request->all());

            return response()->json([
                'data' => SelectSubjectResource::collection($subjects),
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve subjects.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // show list

    public function show(Request $request)
    {
        try {
            $subjects = $this->subjectRepository->findBy($request->get('per_page', 10));

            return response()->json([
                'data' => SubjectResource::collection($subjects),

            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve subjets.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(CreateSubject $request, SubjectService $service)
    {
        try {
            $service->createSubjectInBulk($request->validated());

            return response()->json([
                'message' => 'Subject saved successfully!',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save Subject.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function assignedSubjects(Request $request, int $programId, int $batchId, SubjectService $service)
    {

        try {
            $request->validate([
                'part' => 'required|string',
                'semester' => 'required|string',
            ]);

            $subjects = $service->getSubjects(
                $programId,
                $batchId,
                $request->get('part'),
                $request->get('semester'),

            );

            return response()->json([
                'data' => SubjectResource::collection($subjects),
                'pagination' => $this->pagination($subjects),
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(), // Returns: ["field" => ["The field is required"]]
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve subjects',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    //  update
    public function update(int $id, UpdateSubject $request)
    {
        try {
            $subject = $this->subjectRepository->update($id, $request->validated());

            return response()->json([
                'message' => 'subjecct updated successfully!',
                'data' => $subject,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to update subject.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // on id edit
    public function edit(int $id)
    {
        try {
            $subject = $this->subjectRepository->find($id);

            return response()->json([
                'data' => new SubjectResource($subject),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve subject.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
