<?php

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        $type = TaskType::DOCUMENT_UPLOAD;

        return [
            'project_id' => Project::factory(),
            'assigned_to' => null,
            'responsible_role' => $type->getResponsibleRole(),
            'task_type' => $type,
            'title' => $type->getLabel(),
            'description' => null,
            'priority' => TaskPriority::MEDIUM,
            'status' => TaskStatus::TODO,
            'entered_at' => now(),
        ];
    }
}
