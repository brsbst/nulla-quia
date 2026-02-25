# Critical Patterns

This document outlines the critical patterns that must be followed throughout this Laravel codebase.

## 1. Backed Enums

All status and type fields must use Backed Enums.

**Example:**
```php
<?php

namespace App\Enums;

enum TaskStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
}
```

**Why:** Type safety, IDE autocomplete, and prevents invalid values.

## 2. Action Single Responsibility

Each Action class must have exactly one public `handle()` method.

**Pattern:**
```php
<?php

namespace App\Actions;

final readonly class CreateTask
{
    public function handle(User $user, array $data): Task
    {
        // Single responsibility implementation
    }
}
```

**Why:** Promotes reusability, testability, and clear separation of concerns.

## 3. Config for Thresholds

Use configuration files for all configurable values, not constants.

**Good:**
```php
'max_title_length' => (int) env('TASK_MAX_TITLE_LENGTH', 255),
```

**Bad:**
```php
const MAX_TITLE_LENGTH = 255;
```

**Why:** Environment-specific configuration without code changes.

## 4. PHPStan Array Types

Always specify array value types in PHPStan annotations.

**Pattern:**
```php
/**
 * @param array<string, mixed> $data
 * @return array<int, Task>
 */
```

**Why:** Better static analysis and IDE support.

## 5. FormRequest Getters

FormRequest getters must cast return types explicitly.

**Pattern:**
```php
public function getTitle(): string
{
    return $this->string('title');
}
```

**Why:** Type safety and explicit data handling.

## 6. Eliminate DRY Violations

Extract shared logic to services or traits.

**Why:** Maintainability and single source of truth.

## 7. Prevent N+1 Queries

Always eager load relationships and use `with()` for batch operations.

**Pattern:**
```php
Task::with('user')->get();
```

**Why:** Performance optimization.
