<?php

declare(strict_types=1);

namespace Tests\Unit\Actions;

use App\Actions\CompleteTask;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Tests\TestCase;

final class CompleteTaskTest extends TestCase
{
    public function test_it_completes_a_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create([
            'status' => TaskStatus::PENDING,
        ]);
        $action = new CompleteTask;

        $completedTask = $action->handle($task);

        $this->assertEquals(TaskStatus::COMPLETED, $completedTask->status);
        $this->assertNotNull($completedTask->completed_at);
    }

    public function test_it_persists_completion_to_database(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create([
            'status' => TaskStatus::PENDING,
        ]);
        $action = new CompleteTask;

        $action->handle($task);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => TaskStatus::COMPLETED->value,
        ]);
        $this->assertNotNull($task->fresh()->completed_at);
    }

    public function test_it_returns_fresh_task_instance(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create([
            'status' => TaskStatus::PENDING,
        ]);
        $action = new CompleteTask;

        $completedTask = $action->handle($task);

        $this->assertNotSame($task, $completedTask);
        $this->assertEquals(TaskStatus::COMPLETED, $completedTask->status);
    }

    public function test_it_updates_timestamp_when_completing_already_completed_task(): void
    {
        $user = User::factory()->create();
        $originalTime = now()->subDay();
        $task = Task::factory()->for($user)->create([
            'status' => TaskStatus::COMPLETED,
            'completed_at' => $originalTime,
        ]);
        $action = new CompleteTask;

        $completedTask = $action->handle($task);

        $this->assertEquals(TaskStatus::COMPLETED, $completedTask->status);
        $this->assertNotNull($completedTask->completed_at);
    }
}
