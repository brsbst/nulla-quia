<?php

declare(strict_types=1);

namespace Tests\Unit\Actions;

use App\Actions\CreateTask;
use App\Enums\TaskStatus;
use App\Models\User;
use Tests\TestCase;

final class CreateTaskTest extends TestCase
{
    public function test_it_creates_a_task_for_user(): void
    {
        $user = User::factory()->create();
        $action = new CreateTask();

        $task = $action->handle($user, [
            'title' => 'Test Task',
            'description' => 'Test Description',
        ]);

        $this->assertInstanceOf(\App\Models\Task::class, $task);
        $this->assertEquals('Test Task', $task->title);
        $this->assertEquals('Test Description', $task->description);
        $this->assertEquals(TaskStatus::PENDING, $task->status);
        $this->assertEquals($user->id, $task->user_id);
    }

    public function test_it_creates_task_without_description(): void
    {
        $user = User::factory()->create();
        $action = new CreateTask();

        $task = $action->handle($user, [
            'title' => 'Test Task',
        ]);

        $this->assertNull($task->description);
    }
}
