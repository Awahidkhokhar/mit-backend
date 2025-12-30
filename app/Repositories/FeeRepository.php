<?php

namespace App\Repositories;

use App\Models\Fee;
use App\Repositories\Contracts\FeeRepositoryInterface;
use App\Repositories\Traits\Pagination;

class FeeRepository implements FeeRepositoryInterface
{
    use Pagination;

    public function __construct(private Fee $model) {}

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

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function bulkInsert(array $data)
    {
        $this->model->insert($data);

        return $data;
    }

    public function update(int $id, array $data)
    {
        $fee = $this->find($id);
        $fee->update($data);

        return $fee;
    }

    public function delete(array $ids)
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function findFeesByStudentId(int $studentId)
    {
        return $this->model->where('student_id', '=', $studentId)->orderBy('fees_type')->get();
    }
}
