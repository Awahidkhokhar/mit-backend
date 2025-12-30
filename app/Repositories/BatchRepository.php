<?php

namespace App\Repositories;

use App\Models\Batch;
use App\Repositories\Contracts\BatchRepositoryInterface;
use App\Repositories\Traits\Pagination;

class BatchRepository implements BatchRepositoryInterface
{
    use Pagination;

    public function __construct(private Batch $model) {}

    public function all()
    {
        return $this->model->all();
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function findBy(int $perPage = 10)
    {
        return $this->paginate($this->model, $perPage);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $batch = $this->find($id);
        $batch->update($data);

        return $batch;
    }

    public function delete(array $ids)
    {
        return $this->model->whereIn('id', $ids)->delete();
    }
}
