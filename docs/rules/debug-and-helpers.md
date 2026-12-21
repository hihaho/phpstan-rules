# Debug calls, `invade()` and facade aliases

These rules run without configuration.

## Debug calls

Three rules keep debug calls out of `App\` and `Tests\`:

| Rule                                  | Targets                         | Examples                                                      |
|---------------------------------------|---------------------------------|---------------------------------------------------------------|
| `NoDebugInNamespaceRule`              | Global debug functions          | `dump()`, `dd()`, `ddd()`, `ray()`, `print_r()`, `var_dump()` |
| `ChainedNoDebugInNamespaceRule`       | Method chains on Laravel types  | `collect()->dump()`, `$builder->dd()`                         |
| `StaticChainedNoDebugInNamespaceRule` | Static calls on Laravel facades | `Http::dump()`, `Cache::dd()`                                 |

The chained and static rules only flag methods declared by (or proxied through) `Illuminate\`, so your own `->dump()` method stays clean.

Identifiers:

- `hihaho.debug.noDebugIn{App,Tests}`
- `hihaho.debug.noChainedDebugIn{App,Tests}`
- `hihaho.debug.noStaticChainedDebugIn{App,Tests}`

## `NoInvadeInAppCode`

- Flags [`invade()`](https://github.com/spatie/invade) calls inside `App\`: it is a test helper for reaching into private state.
- Flags `\Livewire\invade()` in any namespace; use the global one from `spatie/invade`.

```php
namespace App\Services;

invade($user)->privateMethod(); // reported
```

Identifiers:

- `hihaho.generic.noInvadeInAppCode`
- `hihaho.generic.disallowedUsageOfLivewireInvade`

## `OnlyAllowFacadeAliasInBlade`

Short facade aliases belong in Blade. In PHP, import the fully qualified facade.

```php
use Route;                            // reported
use Illuminate\Support\Facades\Route; // fine
```

Identifier: `hihaho.generic.onlyAllowFacadeAliasInBlade`
