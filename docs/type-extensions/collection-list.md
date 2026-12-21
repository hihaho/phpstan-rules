# Collection `values()->all()` list typing

`CollectionListAllReturnTypeExtension` types `->values()->all()` on a `Collection`/`LazyCollection` as `list<TValue>` instead of `array<int, TValue>`, so a `@return list<T>` method needs no `array_values()` wrapper. It is registered automatically.

```php
/** @return list<int> */
public function ids(Collection $users): array
{
    return $users->map(fn (User $user): int => $user->id)->values()->all(); // list<int>, no array_values()
}
```

- The receiver must be a direct `->values()` call on a `Support\Collection`/`LazyCollection` or subclass. A chain split across variables, or a bare `Enumerable`, keeps the default type.
- calebdw/phpstan-laravel 1.7 and later types this call the same way; the two work together.
