<?php
namespace App\UseCases\Task;

use App\Interfaces\Repositories\TaskRepositoryInterface;

class ReorderTasks
{
    public function __construct(private TaskRepositoryInterface $repo) {}

    public function execute(array $orderedIds)
    {
        $this->repo->reorder($orderedIds);
    }
}
