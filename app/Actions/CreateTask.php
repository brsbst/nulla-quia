<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;

final readonly class CreateTask
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(User $user, array $data): Task
    {
        return Task::create([
            'user_id' => $user->id,
            'title' => $data['title'],
            'slug' => $data['slug'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => TaskStatus::PENDING,
        ]);
    }
}
