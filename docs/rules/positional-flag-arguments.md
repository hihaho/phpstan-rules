# Positional flag arguments

Flag a bare `true`/`false`/`null` passed **positionally** as the last argument of a **first-party** call. `setActive('name', false)` hides what the flag means; `setActive('name', active: false)` does not.

| Rule                                          | Targets                       | Identifier                                  |
|-----------------------------------------------|-------------------------------|---------------------------------------------|
| `PositionalFlagArgumentMethodCallRule`        | `$obj->method(..., true)`     | `hihaho.conventions.positionalFlagArgument` |
| `PositionalFlagArgumentNullsafeMethodCallRule`| `$obj?->method(..., true)`    | `hihaho.conventions.positionalFlagArgument` |
| `PositionalFlagArgumentStaticCallRule`        | `Klass::method(..., true)`    | `hihaho.conventions.positionalFlagArgument` |
| `PositionalFlagArgumentConstructorRule`       | `new Klass(..., true)`        | `hihaho.conventions.positionalFlagArgument` |

```php
namespace App\Services;

$toggle->setActive('name', false);          // reported — name the flag: active: false
$toggle?->setActive('name', false);         // reported
StaticFlag::toggle('name', false);          // reported
new Widget('name', true);                   // reported

$toggle->setActive('name', active: false);  // fine — already named
```

rector-rules' `FirstPartyFlagArgumentToNamedRector` auto-fixes the flags bare PHPStan can resolve. This rule uses your PHPStan extensions, so in a larastan-equipped app it also reports the receivers Rector cannot resolve.

- Only the last argument, and only when every argument is positional. The parameter must be named and non-variadic, but need not be bool-typed: a bare `null` on a `?Object` parameter is just as opaque.
- Only first-party callees, judged by the method's **declaring** class: vendor parameter names are not semver-stable, so an `App\` class inheriting a vendor method is not flagged.
- Only calls that reach a **native** method. `@method` and `@mixin` methods, macros, larastan's forwarded builder and model-static calls, and anything else that runs through `__call` / `__callStatic` receive their arguments positionally, so a named flag would arrive under a string key.
- Also skipped: `@no-named-arguments` callees, `static::` calls and `new static` (a subclass may rename the parameter), and a union receiver where a member lacks the method.

The first-party namespaces default to:

```neon
parameters:
    positionalFlagArgument:
        firstPartyNamespaces:
            - App
            - Database\Factories
            - Tests
```

## Named-argument manifest (opt-in)

rector-rules' `NamedArgumentFromManifestRector` names flags at the call sites only larastan can resolve. It reads a JSON manifest that this package writes when you include the opt-in extension:

```neon
includes:
    - vendor/hihaho/phpstan-rules/named-argument-manifest.neon

parameters:
    namedArgumentManifest:
        firstPartyNamespaces:
            - App
            - Database\Factories
            - Tests
        outputPath: named-arguments-manifest.json
```

- `vendor/bin/phpstan analyse` then writes one record per site (`{file, line, method, argIndex, paramName, value}`) and reports no errors.
- Your baseline does not apply: baselined sites still appear.
- A nested `outputPath` gets its parent directory created.
