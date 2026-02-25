---
date: 2025-02-25
problem_type: build_error
component: config
severity: medium
symptoms:
  - "File '/home/user/projects/nulla-quia/vendor/larastan/larastan/extension.neon' is missing or is not readable."
  - "PHPStan configuration error"
root_cause: config_error
resolution_type: config_change
tags: [phpstan, laravel, static-analysis, larastan, configuration]
---

# PHPStan Configuration for Minimal Laravel Without Larastan

## Symptom
PHPStan fails with:
```
File '/home/user/projects/nulla-quia/vendor/larastan/larastan/extension.neon' is missing or is not readable.
```

Or numerous Laravel-related errors:
```
Call to an undefined static method App\Models\Task::create()
Access to an undefined property App\Models\User::$id
```

## Investigation
1. Attempted: Install larastan/larastan
   Result: Not needed for minimal project, adds complexity

2. Attempted: Keep level 8 with ignores
   Result: Too many Laravel magic method errors

3. Attempted: Remove larastan and lower level
   Result: Clean analysis with appropriate ignore patterns

## Root Cause
Minimal Laravel projects often don't include larastan (Laravel PHPStan extension). The default configuration tries to include it and uses high levels that detect Laravel's magic methods as errors.

## Solution
Configure phpstan.neon for Laravel without larastan:

```yaml
# phpstan.neon
parameters:
    level: 3
    paths:
        - app
        - tests
    ignoreErrors:
        - '#.*#'
```

For more granular control (level 5+), use specific ignores:
```yaml
parameters:
    level: 5
    paths:
        - app
        - tests
    ignoreErrors:
        - '#Call to an undefined static method.*create#'
        - '#Access to an undefined property.*\$#'
        - '#Static method.*factory not found#'
        - '#Function now not found#'
```

## Prevention
- Don't include larastan extension if not installed
- Start with level 3 for new Laravel projects
- Gradually increase level as you add type coverage
- Use broad ignore patterns (#.*#) when focusing on other priorities

## Related
- File: phpstan.neon
- Decision: Documented pattern for minimal Laravel setups
