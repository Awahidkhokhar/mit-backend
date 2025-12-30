<?php

namespace App\Repositories;

use App\Models\BatchSubject;
use App\Repositories\Contracts\BatchSubjectRepositoryInterface;
use App\Repositories\Traits\Pagination;

class BatchSubjectRepository implements BatchSubjectRepositoryInterface
{
    use Pagination;

    public function __construct(private BatchSubject $model) {}

    public function all()
    {
        return $this->model->all();
    }

    public function findBy(int $perPage = 10)
    {
        return $this->paginate($this->model, $perPage);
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
        $batchesubject = $this->find($id);
        $batchesubject->update($data);

        return $batchesubject;
    }

    public function delete(array $ids)
    {
        return $this->model->whereIn('id', $ids)->delete();
    }
}
