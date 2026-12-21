# Swallowed exceptions

Flag a `catch (Throwable)` or `catch (Exception)` that neither rethrows, reports, nor reads what it caught. Such a catch turns every failure in the `try` block into silent success: the job completes, the request returns 200, and nothing reaches the error tracker.

| Rule                     | Targets                                         | Identifier                             |
|--------------------------|-------------------------------------------------|----------------------------------------|
| `SwallowedExceptionRule` | broad catch whose body never handles the throw  | `hihaho.exceptions.swallowedException` |

It checks nothing by default. Each project lists the namespaces to check:

```neon
parameters:
    swallowedException:
        namespaces:
            - App
        excludeNamespaces:
            - App\Dev
        reportNarrowCatches: false   # true also checks catch (SomeSpecificException)
```

A catch counts as handled when its body contains any of:

- a `throw`
- `report()`, `report_if()`, `report_unless()`, `logger()`, `abort*()`, or any `Log::` call
- `->fail()` or `->release()` on a job. `->failed()` does not count: calling the hook yourself still finishes the job as a success.
- any read of the caught variable, such as `$this->notify($e)`, `return $e` or `fn () => $e->getMessage()`
- `return Response::deny(...)` (`Illuminate\Auth\Access\Response`) or a call to a validation rule's `$fail` closure

```php
try {
    $this->sync();
} catch (Throwable) {          // reported
    return 'default';
}

try {
    $this->sync();
} catch (Throwable $e) {       // fine — $e reaches a helper
    $this->notifyFailure($e);
}
```

Exempt, because the return value carries the failure:

- a method returning `bool` named `check*`, `can*`, `is*`, `has*`, `supports*`, `verify*`, `declares*`, `validate*` or `should*`
- a method returning a nullable type named `try*`, `parse*`, `maybe*`, `find*`, `fetch*` or `resolve*`
- a catch nested inside a catch that already handles its exception (not the other way round)

## Deliberate swallows

A comment in the body is not an exemption. Mark a deliberate swallow with an ignore that says why:

```php
} catch (Throwable) { // @phpstan-ignore hihaho.exceptions.swallowedException (best-effort cache warmup)
```

To make that reason mandatory, set PHPStan's `reportIgnoresWithoutComments: true` in your `phpstan.neon`. The package does not set it for you, because it applies to every ignore in the project.
