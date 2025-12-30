<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Program\CreateProgram;
use App\Http\Requests\Program\DeleteRequest;
use App\Http\Requests\Program\UpdateProgram;
use App\Http\Resources\ProgramResource;
use App\Repositories\Contracts\ProgramRepositoryInterface;
use App\Repositories\Traits\Pagination;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    use Pagination;

    public function __construct(
        private ProgramRepositoryInterface $programRepository
    ) {}

    public function index(Request $request)
    {
        try {
            $programs = $this->programRepository->findBy($request->get('per_page', 10));

            return response()->json([
                'data' => ProgramResource::collection($programs),
                'pagination' => $this->pagination($programs),
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve programs.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(CreateProgram $request)
    {
        try {
            $program = $this->programRepository->create($request->validated());

            return response()->json([
                'message' => 'Program saved successfully!',
                'data' => $program,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save program.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(int $id, UpdateProgram $request)
    {
        try {
            $program = $this->programRepository->update($id, $request->validated());

            return response()->json([
                'message' => 'Program updated successfully!',
                'data' => $program,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to update program.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit(int $id)
    {
        try {
            $program = $this->programRepository->find($id);

            return response()->json([
                'data' => new ProgramResource($program),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve program.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete(DeleteRequest $request)
    {
        try {
            $this->programRepository->delete($request->get('ids'));

            return response()->json([
                'message' => 'Program deleted successfully!',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to delete program.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
