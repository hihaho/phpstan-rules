# Hihaho PHPStan rules

[![Latest Version on Packagist](https://img.shields.io/packagist/v/hihaho/phpstan-rules.svg?style=flat-square)](https://packagist.org/packages/hihaho/phpstan-rules)
[![Tests](https://img.shields.io/github/actions/workflow/status/hihaho/phpstan-rules/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/hihaho/phpstan-rules/actions/workflows/run-tests.yml)
[![PHPStan](https://img.shields.io/github/actions/workflow/status/hihaho/phpstan-rules/phpstan.yml?branch=main&label=phpstan&style=flat-square)](https://github.com/hihaho/phpstan-rules/actions/workflows/phpstan.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/hihaho/phpstan-rules.svg?style=flat-square)](https://packagist.org/packages/hihaho/phpstan-rules)
[![License](https://img.shields.io/packagist/l/hihaho/phpstan-rules.svg?style=flat-square)](LICENSE.md)
[![Laravel Compatibility](https://badge.laravel.cloud/badge/hihaho/phpstan-rules?style=flat)](https://packagist.org/packages/hihaho/phpstan-rules)

Code review keeps catching the same Laravel mistakes: a `dd()` left in a controller, a request field read without validation, an index added to a huge table inside a deploy. These PHPStan rules report them at analyse time, following [Hihaho's Laravel guidelines](https://guidelines.hihaho.com/laravel.html).

For auto-fixes of class-naming and route-group conventions, see [`hihaho/rector-rules`](https://github.com/hihaho/rector-rules).

## Requirements

- PHP 8.4 or higher
- PHPStan 2.1.8 or higher
- Laravel 12.x or 13.x (via `illuminate/support` and `illuminate/database`)

The rules need no Laravel extension for PHPStan. The Laravel type extensions and the presets are tested under both [larastan](https://github.com/larastan/larastan) and [calebdw/phpstan-laravel](https://github.com/calebdw/phpstan-laravel).

## Installation

```bash
composer require --dev hihaho/phpstan-rules
```

With [`phpstan/extension-installer`](https://github.com/phpstan/extension-installer) the rules register themselves. Without it, include the extension in your `phpstan.neon`:

```neon
includes:
    - vendor/hihaho/phpstan-rules/extension.neon
```

## Rules

Each rule has a page in [docs/](docs/README.md). A rule without a configuration key runs as soon as the extension is installed; the others check nothing until you set their key.

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

final class StoreUserController
{
    public function __invoke(Request $request): mixed
    {
        dd($request);                       // reported (debug call)
        $request->input('name');            // reported (unvalidated data)

        return $request->validate(['name' => 'required']); // fine
    }
}
```

| Rule | Reports | Configuration key |
|---|---|---|
| [Debug calls, `invade()` and facade aliases](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/debug-and-helpers.md) | `dd()`, `dump()`, `ray()` and other debug calls in `App\` and `Tests\`; `invade()` in `App\`; a facade alias imported in PHP | none |
| [Request validation](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/request-validation.md) | request data read without validation | none; `noUnsafeRequestData` tunes it |
| [Positional flag arguments](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/positional-flag-arguments.md) | a bare `true`/`false`/`null` passed positionally to a first-party method | none; `positionalFlagArgument` tunes it |
| [Eloquent `$with` property](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/eloquent-with-property.md) | a non-empty `$with` property on a model | none |
| [Trait requires interface](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/trait-requires-interface.md) | a class or enum that uses a trait without the interface it belongs with | `traitRequiresInterface` |
| [Unlocked Livewire id properties](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/unlocked-livewire-id-properties.md) | a public id property on a Livewire component without `#[Locked]` | `unlockedLivewireIdProperty` |
| [Inheritable setting reads](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/inheritable-setting-reads.md) | a direct read of a setting whose `null` means "inherit" | `inheritableSettings` |
| [Slow migration DDL on outlier tables](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/slow-migration-ddl.md) | migration DDL that MySQL cannot apply instantly to a large table | `outlierTables` |
| [Swallowed exceptions](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/swallowed-exceptions.md) | a broad `catch` that neither rethrows, reports nor reads what it caught | `swallowedException` |
| [Unescaped values in raw-HTML sinks](https://github.com/hihaho/phpstan-rules/blob/main/docs/rules/unescaped-html.md) | a value that can carry markup reaching code that prints HTML raw | `unescapedHtml` |

## Presets

Presets are not loaded with the extension. Include each one you want:

```neon
includes:
    - vendor/hihaho/phpstan-rules/presets/final-class-mocks.neon
```

| Preset | Effect | Include only when |
|---|---|---|
| [`disallowed-str-limit.neon`](https://github.com/hihaho/phpstan-rules/blob/main/docs/presets/disallowed-calls.md) | bans `Str::limit()` and `Stringable::limit()` | spaze/phpstan-disallowed-calls is installed |
| [`disallowed-file-responses.neon`](https://github.com/hihaho/phpstan-rules/blob/main/docs/presets/disallowed-calls.md#file-responses) | bans download and stream responses in `fileResponsePaths` | spaze/phpstan-disallowed-calls is installed and `fileResponsePaths` is set |
| [`carbon-strict-mode.neon`](https://github.com/hihaho/phpstan-rules/blob/main/docs/presets/carbon-strict-mode.md) | types Carbon's create methods as never null, and reports a `useStrictMode()` call that can turn strict mode off | Carbon strict mode stays on, and no Carbon subclass changes these methods |
| [`artisan-pending-command.neon`](https://github.com/hihaho/phpstan-rules/blob/main/docs/presets/artisan-pending-command.md) | types a test's `artisan()` as `PendingCommand` and bans turning console mocking off | spaze/phpstan-disallowed-calls 4.9 or later is installed |
| [`facade-spy.neon`](https://github.com/hihaho/phpstan-rules/blob/main/docs/presets/facade-spy.md) | types `Log::shouldHaveReceived()` and other spy assertions on a facade in tests, and reports them elsewhere | tests spy facades |
| [`final-class-mocks.neon`](https://github.com/hihaho/phpstan-rules/blob/main/docs/presets/final-class-mocks.md) | types a double of a final class as `FinalService&MockInterface` instead of `never` | the test run enables dg/bypass-finals |

## Type extensions

| Extension | Types | Configuration key |
|---|---|---|
| [Stubbed methods](https://github.com/hihaho/phpstan-rules/blob/main/docs/type-extensions/stubbed-methods.md) | runtime-only instance methods, such as Faker providers and macros, as a configured return type | `stubbedMethods` |
| [Collection `values()->all()` list typing](https://github.com/hihaho/phpstan-rules/blob/main/docs/type-extensions/collection-list.md) | `->values()->all()` on a collection as `list<TValue>` | none |
| [`str()` helper typing](https://github.com/hihaho/phpstan-rules/blob/main/docs/type-extensions/str-helper.md) | `str($value)` as `Stringable`, also when `$value` can be null | none |
| [Route-model binding typing](https://github.com/hihaho/phpstan-rules/blob/main/docs/type-extensions/route-binding.md) | `$request->route('x')` as the model bound to `x` | `routeBindingProviders`, `routeFiles` |
| [Relation-existence closure builder typing](https://github.com/hihaho/phpstan-rules/blob/main/docs/type-extensions/relation-existence-closures.md) | the closure of `whereHas()` and related methods as the related model's builder | none |

## Testing

```bash
composer test
```

Before opening a PR, run the full pipeline (Pint, Rector, PHPStan, tests):

```bash
composer qa
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for release notes.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md).

## Security

Please email [security@hihaho.com](mailto:security@hihaho.com) instead of
filing a public issue.

## Credits

- [Hihaho](https://github.com/hihaho)
- [All contributors](https://github.com/hihaho/phpstan-rules/contributors)

## License

MIT. See [LICENSE.md](LICENSE.md).
