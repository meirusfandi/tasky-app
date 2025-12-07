<?php
namespace App\UseCases\Task;

use App\Interfaces\Repositories\TaskRepositoryInterface;

class DeleteTask
{
    public function __construct(private TaskRepositoryInterface $repo) {}

    public function execute(int $id)
    {
        return $this->repo->delete($id);
    }
}
