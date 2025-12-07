<?php
namespace App\UseCases\Task;

use App\Interfaces\Repositories\TaskRepositoryInterface;

class UpdateTask
{
    public function __construct(private TaskRepositoryInterface $repo) {}

    public function execute(int $id, array $data)
    {
        return $this->repo->update($id, $data);
    }
}
