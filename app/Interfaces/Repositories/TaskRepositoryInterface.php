<?php
namespace App\Interfaces\Repositories;

use Illuminate\Support\Collection;

interface TaskRepositoryInterface
{
    public function all(?int $projectId = null): Collection;
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function reorder(array $orderedIds): void;
}
