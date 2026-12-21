# Route-model binding typing

`RouteBindingReturnTypeExtension` types `$this->route('x')` / `$request->route('x')` as the model bound to parameter `x`, so you no longer need an `assert($model instanceof Video)` after each call. It reads `Route::model('x', M::class)` and `Route::bind('x', fn (): M => …)` from the providers you list:

```neon
parameters:
    routeBindingProviders:
        - App\Providers\RouteServiceProvider
```

```php
public function handle(Request $request): void
{
    $video = $request->route('video_id'); // Video — no assert() needed
}
```

> **The bound model is typed non-null.** That is wrong when the current route lacks the parameter (an optional `{param?}` segment, or middleware shared with routes without it). Keep an explicit null check in that code.

> **Expect a one-time cleanup.** Existing `assert()` and `instanceof` guards after `route('x')` become "always true", and `treatPhpDocTypesAsCertain: false` does not soften that. Remove them, except on the routes above.

- Only a single constant-string argument is narrowed, and only the instance method (not the `Request::` facade).
- A `Route::bind()` closure without a return type, and a `Route::model()` with a missing-model callback, are skipped.

## Implicit bindings

List your route files to also type parameters bound by the controller's type-hint:

```neon
parameters:
    routeFiles:
        - routes/web.php
        - routes/api.php
```

- It reads `Route::<verb>('uri/{param}', Action)` for an invokable `Controller::class` or `[Controller::class, 'method']`.
- It matches the parameter by name or `Str::snake()` as Laravel does, and unions across routes.
- Explicit provider bindings win.
- Closures, group-level controllers, `Route::resource`, non-model type-hints and unreadable files keep the default type.
- Paths resolve from the directory PHPStan runs in, and the files are parsed, not executed.
