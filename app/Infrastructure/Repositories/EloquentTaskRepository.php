<?php
namespace App\Infrastructure\Repositories;

use App\Interfaces\Repositories\TaskRepositoryInterface;
use App\Models\Task as EloquentTask;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentTaskRepository implements TaskRepositoryInterface
{
    public function all(?int $projectId = null): Collection
    {
        $query = EloquentTask::orderBy('priority', 'asc');
        if ($projectId) {
            $query->where('project_id', $projectId);
        }
        return $query->get();
    }

    public function find(int $id)
    {
        return EloquentTask::findOrFail($id);
    }

    public function create(array $data)
    {
        // If no priority provided, push to bottom with highest priority index +1
        if (!isset($data['priority'])) {
            $max = EloquentTask::max('priority') ?? 0;
            $data['priority'] = $max + 1;
        }
        return EloquentTask::create($data);
    }

    public function update(int $id, array $data)
    {
        $task = $this->find($id);
        $task->update($data);
        return $task;
    }

    public function delete(int $id)
    {
        $task = $this->find($id);
        return $task->delete();
    }

    public function reorder(array $orderedIds): void
    {
        DB::transaction(function () use ($orderedIds) {
            foreach ($orderedIds as $index => $id) {
                EloquentTask::where('id', $id)->update(['priority' => $index + 1]);
            }
        });
    }
}
