<?php
namespace App\UseCases\Task;

use App\Interfaces\Repositories\TaskRepositoryInterface;

class CreateTask
{
    public function __construct(private TaskRepositoryInterface $repo) {}

    public function execute(array $data)
    {
        return $this->repo->create($data);
    }
}
