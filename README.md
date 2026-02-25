# nulla-quia

Task #1 in numquam sint project

## Description

Consequatur sunt quos qui mollitia qui eos. Quaerat beatae aspernatur explicabo at sunt. Omnis in quia et suscipit. Et dicta adipisci modi voluptatem quos repudiandae. Incidunt sunt velit tempora.

## Project Structure

This is a Laravel project initialized with:
- Backed Enums for status fields (TaskStatus)
- Single-responsibility Actions pattern
- Configurable thresholds via config files
- Example Model, Actions, and Tests

## Conventions

See `AGENTS.md` for project-wide conventions and sub-directory AGENTS.md files for specific patterns.

## Installation

```bash
composer install
cp .env.example .env
```

## Running Checks

```bash
# Run all checks
composer check

# Individual checks
composer validate --strict  # Validate composer.json
composer audit              # Security audit
composer test               # Run PHPUnit tests
composer phpstan            # Static analysis
composer pint               # Code style check
```
