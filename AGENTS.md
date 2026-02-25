# AI Agent Conventions

## Project Structure

This is a Laravel project following standard conventions.

## Critical Patterns

1. **Use Backed Enums** for all status/type fields
2. **Actions have single responsibility** - one public `handle()` method per Action
3. **Eliminate DRY** - extract shared logic to services
4. **Prevent N+1 queries** - batch load related data
5. **FormRequest getters must cast** return types explicitly
6. **PHPStan array types** require value type specification
7. **Use Config** for configurable thresholds (not constants)

## Directory Rules

See sub-directory AGENTS.md files for specific conventions.
