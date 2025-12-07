<?php
namespace App\Domain\Entities;

use Carbon\Carbon;

class Tasks
{
    public ?int $id;
    public string $name;
    public int $priority;
    public ?int $project_id;
    public ?Carbon $created_at;
    public ?Carbon $updated_at;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? '';
        $this->priority = $data['priority'] ?? 0;
        $this->project_id = $data['project_id'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }
}
