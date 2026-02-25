---
date: 2025-02-25
problem_type: build_error
component: config
severity: medium
symptoms:
  - "A script named validate would override a Composer command and has been skipped"
  - "A script named audit would override a Composer command and has been skipped"
  - "sh: 1: phpunit: not found"
root_cause: config_error
resolution_type: config_change
tags: [composer, scripts, naming, laravel]
---

# Composer Script Name Conflicts with Built-in Commands

## Symptom
When running `composer check`, seeing warnings like:
```
A script named validate would override a Composer command and has been skipped
A script named audit would override a Composer command and has been skipped
sh: 1: phpunit: not found
```

## Investigation
1. Attempted: Keep script names as 'validate' and 'audit'
   Result: Composer has built-in commands with these names, causing conflicts

2. Attempted: Use just executable names like 'phpunit' instead of 'vendor/bin/phpunit'
   Result: Works only after composer install, fails in clean environments

## Root Cause
Composer reserves certain command names for built-in functionality:
- `validate` - Built-in composer validate command
- `audit` - Built-in composer audit command

Using these names in composer.json scripts causes them to be skipped.

## Solution
Rename scripts to avoid conflicts and use full vendor/bin paths:

```json
{
    "scripts": {
        "check": [
            "@validate-json",
            "@security-audit",
            "@test",
            "@phpstan",
            "@pint"
        ],
        "validate-json": "composer validate --strict",
        "security-audit": "composer audit",
        "test": "vendor/bin/phpunit",
        "phpstan": "vendor/bin/phpstan analyse --configuration=phpstan.neon --memory-limit=512M",
        "pint": "vendor/bin/pint --test"
    }
}
```

## Prevention
- Always check if script names conflict with Composer built-ins: https://getcomposer.org/doc/03-cli.md
- Common reserved names: validate, audit, install, update, require, remove, search, show, status, outdated
- Use vendor/bin/ prefix for all executable paths in scripts

## Related
- Location: composer.json scripts section
- Pattern: Always use descriptive names like 'validate-json' instead of 'validate'
