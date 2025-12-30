<?php

namespace App\Repositories;

use App\Models\Subject;
use App\Repositories\Contracts\SubjectRepositoryInterface;
use App\Repositories\Traits\Pagination;

class SubjectRepository implements SubjectRepositoryInterface
{
    use Pagination;

    public function __construct(private Subject $model) {}

    public function all()
    {
        return $this->model->all();
    }

    public function findBy()
    {
        return $this->model->get();
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function bulkInsert(array $data): bool
    {
        return $this->model->insert($data);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $subject = $this->find($id);
        $subject->update($data);

        return $subject;
    }

    public function delete(array $ids)
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function findByPart(string $part)
    {
        return $this->model
            ->where('part', $part)
            ->first();
    }

    public function findByBatchSubjects(int $programId, int $batchId, string $part, string $semester, int $perPage = 10)
    {
        return $this->model
            ->where('program_id', '=', $programId)
            ->whereHas('assignments', function ($query) use ($batchId, $part, $semester) {
                $query->where('batch_id', $batchId)
                    ->where('part', $part)
                    ->where('semester', $semester);
            })
            ->with(['program', 'assignments.batch']) // Eager load for the Resource
            ->paginate($perPage);
    }
}
