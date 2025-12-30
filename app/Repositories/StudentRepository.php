<?php

namespace App\Repositories;

use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Traits\Pagination;
use App\Services\StudentPhotoService;

class StudentRepository implements StudentRepositoryInterface
{
    use Pagination;

    public function __construct(private Student $model) {}

    public function all()
    {
        return $this->model->all();
    }

    public function findBy(int $perPage = 10)
    {
        return $this->paginate($this->model, $perPage);
    }

    public function findByBatchId(int $batchId, int $perPage = 10)
    {
        $students = $this->model->where('batch_id', '=', $batchId);

        return $this->paginate($students, $perPage);
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        if (isset($data['photos'])) {
            $photoService = new StudentPhotoService;
            $data['photos'] = $photoService->upload($data['photos']);
        }

        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $student = $this->find($id);
        if (isset($data['photos'])) {
            $photoService = new StudentPhotoService;
            $data['photos'] = $photoService->upload($data['photos']);
        }
        $student->update($data);

        return $student;
    }

    public function delete(array $ids)
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function findByRollno(string $rollNo, array $cols = ['id'])
    {
        return Student::select(implode(',', $cols))
            ->where('roll_no', $rollNo)
            ->first();
    }
}
