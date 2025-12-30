<?php

namespace App\Repositories\Contracts;

interface SubjectRepositoryInterface
{
    public function all();

    public function find(int $id);

    public function findBy();

    public function findByPart(string $part);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(array $id);

    public function bulkInsert(array $data);

    public function findByBatchSubjects(int $programId, int $batchId, string $part, string $semester, int $perPage = 10);
}
