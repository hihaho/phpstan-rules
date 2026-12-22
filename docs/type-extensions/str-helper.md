# `str()` helper typing

`StrHelperReturnTypeExtension` types Laravel's `str($value)` as `Stringable`, also when `$value` can be null. It is registered automatically.

The framework declares the return type as `object` for a null argument, so PHPStan reports method calls on `str($nullable)`. At runtime only a call without arguments returns something other than a `Stringable`.

```php
function slug(?string $title): string
{
    return str($title)->slug()->toString(); // str($title) is Stringable, no cast or null check needed
}
```

- `str()` without arguments and `str(...$arguments)` keep their default type.
- larastan already types `str()` with one argument this way; the two work together. calebdw/phpstan-laravel removed its version in 1.6.0.
