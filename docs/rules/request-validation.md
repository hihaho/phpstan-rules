# Request validation

Four rules flag unvalidated request data. Use validated data instead: `$request->validated()`, `$request->safe()->string('key')`, or the array `$request->validate([...])` returns.

| Rule                              | Targets                                                          | Identifier                                      |
|-----------------------------------|------------------------------------------------------------------|-------------------------------------------------|
| `NoUnsafeRequestDataRule`         | Method calls on `Request` / `FormRequest`                        | `hihaho.validation.noUnsafeRequestData`         |
| `NoUnsafeRequestHelperRule`       | `request('key')` helper with a literal arg                       | `hihaho.validation.noUnsafeRequestHelper`       |
| `NoUnsafeRequestFacadeRule`       | Static calls on `Illuminate\Support\Facades\Request`             | `hihaho.validation.noUnsafeRequestFacade`       |
| `UnvalidatedFormRequestFieldRule` | `$this->input('key')` inside a `FormRequest`, `key` ∉ `rules()`  | `hihaho.validation.unvalidatedFormRequestField` |

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as RequestFacade;

final class StoreUserController
{
    public function __invoke(Request $request): mixed
    {
        $request->input('name');              // reported (data)
        request('id');                        // reported (helper)
        RequestFacade::boolean('debug');      // reported (facade)

        $request->safe()->string('name');     // fine

        return $request->validate(['name' => 'required']);
    }
}
```

- Reads on a `FormRequest` are flagged too: its inherited readers still return keys outside `rules()`.
- Reads from `$this` inside a `Request` subclass, including your own `FormRequest` bases, are exempt. `UnvalidatedFormRequestFieldRule` covers that exemption from the other side: it flags `$this->boolean('submit_redirect')` when `rules()` never declares `submit_redirect`.
- `UnvalidatedFormRequestFieldRule` only reads a literal `return [...]` from `rules()`, including one on a base class; a nested rule key such as `address.street` covers a read of `address`. A `rules()` it cannot read statically, or a class that overrides `prepareForValidation()`, `validationData()` or `all()`, is skipped.
- Data passed straight to `check()` or `validate()` of a `SanderMuller\FluentValidation\RuleSet` is not flagged by `NoUnsafeRequestDataRule`, because the rule set validates it: `$rules->check($request->all())`. A read that is also assigned or given to another call is still reported: `$rules->check($input = $request->all())`.
- Not flagged: zero-argument `request()`, static calls on `Illuminate\Http\Request` itself (`Request::capture()`), ArrayAccess (`$request['x']`), magic properties (`$request->x`) and `InputBag` reads (`$request->query->get('x')`, `->headers`, `->cookies`). Watch the `InputBag` path in code review so it does not become a way around the rule.

## Configuration

```neon
parameters:
    noUnsafeRequestData:
        namespaces:
            - App
        excludeNamespaces:
            - App\Providers         # Laravel bootstrap (default)
            - App\Http\Responses    # Fortify response contracts (default)
            # - App\Http\Resources  # opt-in: accept toArray(Request) reads
        unsafeMethods:
            # full default list in extension.neon
            - input
            - all
            - get
```

- `App\Providers` and `App\Http\Responses` are excluded by default: their signatures come from the framework and have no FormRequest to route data through.
- `UnvalidatedFormRequestFieldRule` reuses these namespaces and keeps its own reader list under `unvalidatedFormRequestField.accessors` (defaults in `extension.neon`).

## Adopting on an existing codebase

The first run reports a lot. Generate a baseline and work it down over several PRs:

```bash
vendor/bin/phpstan analyse --generate-baseline
```

Patterns that stay baselined:

- Dynamic-key admin CRUD, such as `$request->collect('fields')->each(...)` with schema-driven keys. Suppress inline:
  ```php
  // @phpstan-ignore hihaho.validation.noUnsafeRequestData
  $value = $request->input($field->key);
  ```
- `JsonResource::toArray(Request)`. Add `App\Http\Resources` to `excludeNamespaces` if you accept the pattern.

Common traps:

- An injected FormRequest is not enough. The rule fires when it has no `rules()` (an auth-only wrapper) or its rules do not cover the key.
- `validated()` drops keys outside `rules()`, nested ones included. A read of `interactions.$.foo` only migrates once a nested rule covers it.
- Livewire and Filament input arrives through component props and form schemas, which these rules do not read. A low hit count there proves nothing; review `mount()` and submit paths yourself.
- A hit in a `Support` or utility namespace often points at dead code. Check the callers before baselining it.
