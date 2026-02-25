<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\TaskStatus;
use App\Models\Task;

final readonly class CompleteTask
{
    public function handle(Task $task): Task
    {
        $task->update([
            'status' => TaskStatus::COMPLETED,
            'completed_at' => now(),
        ]);

        return $task->fresh();
    }
}
