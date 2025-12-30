<?php

namespace App\Repositories\Contracts;

interface FeeRepositoryInterface
{
    public function all();

    public function find(int $id);

    public function findBy(int $perPage = 10);

    public function findFeesByStudentId(int $studentId);

    public function create(array $data);

    public function bulkInsert(array $data);

    public function update(int $id, array $data);

    public function delete(array $id);
}
