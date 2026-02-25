---
date: 2025-02-25
problem_type: logic_error
component: model
severity: high
symptoms:
  - "Test failure: Failed asserting that null is not null"
  - "completed_at field not being updated in database"
  - "Field updates in Action but doesn't persist"
root_cause: missing_validation
resolution_type: code_fix
tags: [laravel, model, fillable, mass-assignment, eloquent]
---

# Laravel Model: Missing Field in $fillable Array

## Symptom
Action updates a field but it doesn't persist to database:
```php
$task->update([
    'status' => TaskStatus::COMPLETED,
    'completed_at' => now(),
]);
```

Test fails with:
```
Failed asserting that null is not null.
```

The `completed_at` field remains null despite being set in the Action.

## Investigation
1. Attempted: Check if update() returns true
   Result: Returns true but field still null

2. Attempted: Check database directly
   Result: Field is null in database, update not persisting

3. Attempted: Check Model $fillable
   Result: 'completed_at' was missing from $fillable array

## Root Cause
Laravel's Eloquent uses mass assignment protection via the $fillable array. When a field is not in $fillable, it's silently ignored during create() or update() operations, even when explicitly passed.

## Solution
Add all fields that Actions will update to the model's $fillable array:

```php
// Before (broken)
protected $fillable = [
    'user_id',
    'title',
    'description',
    'status',
];

// After (fixed)
protected $fillable = [
    'user_id',
    'title',
    'description',
    'status',
    'completed_at',
];
```

## Prevention
- When creating Actions that update models, immediately check $fillable
- Use $guarded = [] only for development, never in production
- Add test that verifies field persistence to catch this early
- Document which fields each Action updates in the Action's docblock

## Warning Signs
- Update returns true but field is null
- Field is in database schema but always null
- Works when using $task->field = value; $task->save() but not with update()

## Related
- File: app/Models/Task.php
- Pattern: Always audit $fillable when creating/updating Actions
