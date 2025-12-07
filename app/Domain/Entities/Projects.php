<?php
namespace App\Domain\Entities;

class Projects
{
    public ?int $id;
    public string $name;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? '';
    }
}
