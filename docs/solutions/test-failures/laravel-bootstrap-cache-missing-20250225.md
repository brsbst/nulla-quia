---
date: 2025-02-25
problem_type: test_failure
component: test
severity: high
symptoms:
  - "Exception: The /home/user/projects/nulla-quia/bootstrap/cache directory must be present and writable."
  - "RuntimeException in PackageManifest.php"
root_cause: missing_directory
resolution_type: config_change
tags: [laravel, testing, bootstrap, cache, permissions]
---

# Laravel Testing: Bootstrap Cache Directory Missing

## Symptom
Tests fail immediately with error:
```
Exception: The /home/user/projects/nulla-quia/bootstrap/cache directory must be present and writable.

/home/user/projects/nulla-quia/vendor/laravel/framework/src/Illuminate/Foundation/PackageManifest.php:179
```

## Investigation
1. Attempted: Just create the directory with mkdir
   Result: Directory created but tests still failed due to permissions

2. Attempted: Check if directory exists in git
   Result: Empty directories aren't tracked by git

## Root Cause
Laravel's PackageManifest requires the bootstrap/cache directory to exist and be writable during test bootstrapping. When setting up a new Laravel project structure, this directory is often missing since:
1. It's not created by default when creating the directory structure
2. Empty directories aren't tracked by git
3. Laravel's bootstrap/app.php doesn't auto-create it

## Solution
Create the directory with proper permissions:

```bash
mkdir -p bootstrap/cache
chmod 755 bootstrap/cache
```

Add to .gitignore to ignore cache files but keep directory:
```gitignore
# Keep directory but ignore cache files
/bootstrap/cache/*.php
```

## Prevention
- Always create bootstrap/cache when setting up Laravel project structure
- Include .gitkeep or document the requirement in README
- Add directory creation to setup scripts

## Related
- File: bootstrap/app.php
- Pattern: Laravel requires writable cache directories even in testing
