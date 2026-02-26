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
        $action = new CreateTask;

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
        $action = new CreateTask;

        $task = $action->handle($user, [
            'title' => 'Test Task',
        ]);

        $this->assertNull($task->description);
    }

    public function test_it_persists_task_to_database(): void
    {
        $user = User::factory()->create();
        $action = new CreateTask;

        $task = $action->handle($user, [
            'title' => 'Database Test',
            'description' => 'Description',
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'user_id' => $user->id,
            'title' => 'Database Test',
            'description' => 'Description',
            'status' => TaskStatus::PENDING->value,
            'slug' => 'database-test',
        ]);
    }

    public function test_it_creates_task_with_pending_status_by_default(): void
    {
        $user = User::factory()->create();
        $action = new CreateTask;

        $task = $action->handle($user, [
            'title' => 'Pending Task',
        ]);

        $this->assertEquals(TaskStatus::PENDING, $task->status);
    }

    public function test_it_generates_slug_from_title(): void
    {
        $user = User::factory()->create();
        $action = new CreateTask;

        $task = $action->handle($user, [
            'title' => 'Test Task Title',
        ]);

        $this->assertEquals('test-task-title', $task->slug);
    }

    public function test_it_truncates_long_slugs_to_fifty_characters(): void
    {
        $user = User::factory()->create();
        $action = new CreateTask;
        $longTitle = 'This is a very long task title that should be truncated to fifty characters maximum in the slug generation process';

        $task = $action->handle($user, [
            'title' => $longTitle,
        ]);

        $this->assertLessThanOrEqual(50, strlen($task->slug));
        $this->assertStringStartsWith('this-is-a-very-long-task-title-that-should-be', $task->slug);
    }

    public function test_it_allows_custom_slug_to_be_provided(): void
    {
        $user = User::factory()->create();
        $action = new CreateTask;

        $task = $action->handle($user, [
            'title' => 'Test Task Title',
            'slug' => 'custom-slug',
        ]);

        $this->assertEquals('custom-slug', $task->slug);
    }
}
