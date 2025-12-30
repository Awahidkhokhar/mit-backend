<?php

namespace App\Repositories;

use App\Models\Program;
use App\Repositories\Contracts\ProgramRepositoryInterface;
use App\Repositories\Traits\Pagination;

class ProgramRepository implements ProgramRepositoryInterface
{
    use Pagination;

    public function __construct(private Program $model) {}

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

    public function update(int $id, array $data)
    {
        $program = $this->find($id);
        $program->update($data);

        return $program;
    }

    public function delete(array $ids)
    {
        return $this->model->whereIn('id', $ids)->delete();
    }
}
