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
        $action = new CompleteTask();

        $completedTask = $action->handle($task);

        $this->assertEquals(TaskStatus::COMPLETED, $completedTask->status);
        $this->assertNotNull($completedTask->completed_at);
    }
}
