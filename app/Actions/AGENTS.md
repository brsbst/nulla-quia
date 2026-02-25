# AI Agent Conventions

## Actions Directory

All Actions in this directory follow these conventions:

1. **Single Responsibility**: Each Action has exactly one public `handle()` method
2. **Immutable**: Use `readonly` classes where possible
3. **Explicit Types**: All parameters and return types must be explicitly declared
4. **No Side Effects**: Actions should be pure and predictable

## Pattern

```php
<?php

declare(strict_types=1);

namespace App\Actions;

final readonly class ExampleAction
{
    public function handle(InputType $input): OutputType
    {
        // Single responsibility implementation
    }
}
```
