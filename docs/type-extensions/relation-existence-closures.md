# Relation-existence closure builder typing

`RelationExistenceClosureBuilderParameterExtension` types the closure of a relation-existence query as the *related* model's builder. Without it, a string relation name falls back to `Builder<Model>`, and under `checkModelProperties` every valid related column fails. It is registered automatically.

It covers:

- `whereHas`, `orWhereHas`, `whereDoesntHave` and `orWhereDoesntHave`
- `has`, `orHas`, `doesntHave` and `orDoesntHave`

```php
/** @param Builder<User> $query */
public function scopeWithPublishedPosts(Builder $query): void
{
    $query->whereHas('posts', function (Builder $q): void {
        $q->where(Post::STATUS, Post::PUBLISHED); // $q is Builder<Post>
    });
}
```

> **Use `void` closures.** `Builder<TModel>` is invariant, so a closure that *returns* the narrowed builder (`fn ($q) => $q->where(...)`) reports `return.type: should return Builder<Model> but returns Builder<RelatedModel>`. The return value is ignored at runtime anyway.

- Nested relations (`'posts.comments'`) resolve to the last model, and a custom builder is kept.
- A relation it cannot prove keeps the default type.
- larastan 3.12 and later and calebdw/phpstan-laravel type these closures themselves, so the extension matters only on older larastan or without either; it gives the same types alongside them.
