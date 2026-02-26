<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

final class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'status' => TaskStatus::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateSlug(string $title): string
    {
        $maxLength = config('app.task.max_slug_length', 50);
        $slug = Str::slug($title);

        return Str::limit($slug, $maxLength, '');
    }

    protected static function boot(): void
    {
        parent::boot();

        self::creating(function (self $task): void {
            if (empty($task->slug)) {
                $task->slug = self::generateSlug($task->title);
            }
        });
    }
}
