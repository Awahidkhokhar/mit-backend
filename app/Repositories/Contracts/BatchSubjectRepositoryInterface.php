<?php

namespace App\Repositories\Contracts;

interface BatchSubjectRepositoryInterface
{
    public function all();

    public function find(int $id);

    public function findBy(int $perPage = 10);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(array $id);

    public function bulkInsert(array $data);
}
