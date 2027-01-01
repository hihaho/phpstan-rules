# Changelog

All notable changes to `hihaho/phpstan-rules` will be documented in this file.

## v4.4.1 - 2027-01-01

<!-- verified-sha: 9e79e2ebb9b5605da3d478abef03fe88fc87ffa9 -->

### Fixed

- `noUnsafeRequestData` no longer reports request data passed straight to `check()` or `validate()` of a fluent `RuleSet` (#129).
- The `facade-spy.neon` preset types `Log::shouldHaveReceived('info')->once()` correctly on Laravel 13.50 (#130).
- The `facade-spy.neon` preset again reports spy assertions outside tests on Laravel 13.50 (#130).

**Full changelog**: https://github.com/hihaho/phpstan-rules/compare/v4.4.0...v4.4.1

## v4.4.0 - 2026-12-22

<!-- verified-sha: 6c6ec9d4d82d683123ee9558c6dd825643afedfa -->

### Added

- Laravel's `str($value)` is now typed as `Stringable` when `$value` can be null, so `str($nullable)->slug()` no longer reports an error. The extension loads automatically. See [`str()` helper typing](https://github.com/hihaho/phpstan-rules/blob/main/docs/type-extensions/str-helper.md).

### Internal

- Tested the new type without a Laravel extension, under larastan and under calebdw/phpstan-laravel.

**Full changelog**: https://github.com/hihaho/phpstan-rules/compare/v4.3.0...v4.4.0

## v4.3.0 - 2026-12-21

<!-- verified-sha: ff9ac3e38b95cf2bd8d84b555d2613503501e5b1 -->

### Added

- The `carbon-strict-mode` preset now reports a `useStrictMode()` call with any argument other than `true`, as `hihaho.carbon.strictModeOff`.
  It covers calls on a Carbon class, the `Date` facade and Laravel's `DateFactory`. With strict mode off, Carbon's create methods return null again, while the preset types them as never null.

### Changed

- Moved the documentation of each rule, preset and type extension from the README to pages under [`docs/`](https://github.com/hihaho/phpstan-rules/tree/main/docs). The README lists them in tables that link to those pages.

### Internal

- Tested the new check without a Laravel extension, under larastan and under calebdw/phpstan-laravel.

**Full changelog**: https://github.com/hihaho/phpstan-rules/compare/v4.2.0...v4.3.0

## v4.2.0 - 2026-12-21

<!-- verified-sha: b4aab1008d4b9fa33008eb49d57959201a34809d -->

### Added

- Added `presets/carbon-strict-mode.neon` (opt-in): Carbon's `create()`, `createFromFormat()` and related create methods are typed as never null.
  Include it only when strict mode stays on and no Carbon subclass sets `$createFromFormatFunction` or overrides `rawCreateFromFormat()` or `isStrictModeEnabled()`.
- Added `presets/artisan-pending-command.neon` (opt-in): a test's `artisan()` is typed as `PendingCommand`, and turning console mocking off is banned.
  Requires spaze/phpstan-disallowed-calls 4.9 or later.
- Added `presets/facade-spy.neon` (opt-in): spy assertions such as `Log::shouldHaveReceived()` pass in tests and are reported elsewhere.
- Added `presets/final-class-mocks.neon` (opt-in): doubles of final classes are typed as `FinalService&MockInterface` instead of `never`.
  Include it only when dg/bypass-finals removes the `final` keyword in your test run.

### Fixed

- Fixed the `disallowed-file-responses` preset missing `Storage::download()` and `Storage::response()` under larastan and calebdw/phpstan-laravel before 1.6.

### Internal

- Tested the type extensions and presets under larastan and calebdw/phpstan-laravel.

**Full changelog**: https://github.com/hihaho/phpstan-rules/compare/v4.1.1...v4.2.0

## v4.1.1 - 2026-12-08

<!-- verified-sha: b58bf3d9c32ab3ecc59969cef3e541b5355eb7d3 -->
### Fixed

- `hihaho.livewire.unlockedIdProperty` now also checks the public id properties that a constructor promotes, in a Livewire component, a form object or a trait. If you set `unlockedLivewireIdProperty.namespaces`, you can see new errors after upgrading. ([#119](https://github.com/hihaho/phpstan-rules/pull/119))
- The rule no longer reports a readonly id property. A readonly property cannot change once it is set, so the browser cannot change it. An ignore on such a property is now unmatched: remove it. ([#119](https://github.com/hihaho/phpstan-rules/pull/119))

**Full changelog**: https://github.com/hihaho/phpstan-rules/compare/v4.1.0...v4.1.1

## v4.1.0 - 2026-12-08

<!-- verified-sha: d76b73bcb8ad153eb313413dc284159ce5676e4b -->
### Added

- `hihaho.livewire.unlockedIdProperty` now also checks the public id properties that a trait adds to a Livewire component or form object. The new `UnlockedIdTraitPropertyRule` reports such a property in the trait file, once for each component that uses the trait, and names the component. The namespace lists match the component's namespace, not the trait's. One `@phpstan-ignore` on the trait property covers every component. A property that the component declares again is checked only on the component. If you set `unlockedLivewireIdProperty.namespaces`, you can see new errors after upgrading. ([#117](https://github.com/hihaho/phpstan-rules/pull/117))

**Full changelog**: https://github.com/hihaho/phpstan-rules/compare/v4.0.1...v4.1.0

## v4.0.1 - 2026-11-19

<!-- verified-sha: 83133ada9970c375357c70f2a9bebcb47c40bf4b -->
### Fixed

- The positional flag rules (`hihaho.conventions.positionalFlagArgument`) and the named-argument manifest no longer name a flag on a call that runs through `__call` or `__callStatic`. Those methods receive their arguments as a positional array, so a named flag arrived under a string key. Skipped now: `@method` and `@mixin` methods, macros, larastan's forwarded builder and model-static calls, a protected or private method called from outside, `@no-named-arguments` callees, `static::` calls and `new static`, and a union receiver where a member lacks the method. You may see fewer errors and manifest records after upgrading. Nothing new is reported. ([#110](https://github.com/hihaho/phpstan-rules/pull/110))
- The manifest kept only one record when a chain had two flag calls, as in `$a->first('x', true)->second('y', false)`. Both are recorded now. ([#110](https://github.com/hihaho/phpstan-rules/pull/110))

**Full changelog**: https://github.com/hihaho/phpstan-rules/compare/v4.0.0...v4.0.1

## v4.0.0 - 2026-10-28

<!-- verified-sha: d81d3dce16a82186ed394b513744abd320a40f04 -->
### Breaking

**PHP 8.4 is now required.** The package source uses PHP 8.4 syntax, so it no longer loads on PHP 8.3. Stay on `^3.18` until your project runs 8.4. See [UPGRADING.md](https://github.com/hihaho/phpstan-rules/blob/main/UPGRADING.md#upgrading-from-3x-to-40).

### Added

Every new rule is inert until you list the namespaces or classes it should check, so upgrading reports nothing new on its own.

**Swallowed exceptions** (`hihaho.exceptions.swallowedException`). A `catch (Throwable)` or `catch (Exception)` that never rethrows, reports or reads what it caught is reported. Bool probes (`is*()`, `has*()`), nullable fetches (`try*()`, `find*()`), typed denials and a catch nested inside a reporting catch are exempt. Enable it with `swallowedException.namespaces`; `reportNarrowCatches` extends it to every caught type.

**Unescaped values in raw-HTML sinks** (`hihaho.html.unescapedBuilderContent`, `hihaho.html.unescapedHtmlField`). A value that can carry markup is reported when it reaches the content argument of a spatie/laravel-html builder call, or the callback return of a Nova `->asHtml()` field:

```php
html()->a($url, $title);              // reported: a() renders its content raw
html()->a($url)->text($title);        // fine
```
Concatenations, interpolations and `sprintf()` are judged part by part. Enable it with `unescapedHtml.namespaces`.

**Unlocked Livewire id properties** (`hihaho.livewire.unlockedIdProperty`). A public `id`, `*Id`, `*Uuid` or `*_id` property on a Livewire component or form object without `#[Locked]` is reported, because the browser can change it. Enable it with `unlockedLivewireIdProperty.namespaces`.

**Inheritable setting reads** (`hihaho.conventions.inheritableSettingRead`). A direct read of a property that stores `null` to mean "inherit from the parent" is reported; writes are not. Configure the classes and properties with `inheritableSettings`.

**Disallowed-call presets** for spaze/phpstan-disallowed-calls, opt-in under `presets/`. `disallowed-str-limit.neon` bans `Str::limit()` as a length cap. `disallowed-file-responses.neon` bans download and stream responses in the paths you list in `fileResponsePaths`.

### Notes

Mark a deliberate case with `@phpstan-ignore <identifier> (reason)`. PHPStan makes the reason mandatory only through its global `reportIgnoresWithoutComments: true` setting.

`CombinedMethodCallRule` and `CombinedStaticCallRule` take a new `htmlSink` constructor argument. Both are registered from `extension.neon`, so this only matters if you construct them yourself.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.18.1...v4.0.0

## v3.18.1 - 2026-09-04

<!-- verified-sha: c3c07a38116ca9bfc7f492e9ddc5462d849b8759 -->
### Fixed

**A migration that read its definition map twice lost it.** Resolution was abandoned whenever the property was mentioned again, so a `down()` iterating `array_reverse(array_keys($this->columns))` to drop the columns in reverse — the natural way to write a reversible guarded migration — made the `up()` loop unreadable and reported `hihaho.database.uncheckableSchemaChange` on code the rule could read perfectly well.

Reading an array cannot change it, since PHP hands out a copy. Only aliasing or writing through it can, and those are now what disqualify the property: a reference bind, a by-reference `foreach`, `unset()`, `++`/`--`, a by-reference return, and an argument the callee takes by reference. That last one comes from PHPStan's reflection rather than a list kept by hand, so `array_push()` and `sort()` disqualify the property while `count()` and `array_keys()` leave it readable. A call this cannot resolve counts as by reference.

An element of the array counts as the array throughout: replacing one entry replaces a definition the literal still shows. That covers a reference bind to an element, an element passed to a by-reference parameter, and a write through nested dimensions, which the previous check missed because it stripped only one level.

### Notes

Migrations that read their definition map outside the loop were reported as uncheckable in 3.18.0 and are analysed normally now, so expect real findings in their place. Nothing that was reported for a substantive reason stops being reported.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.18.0...v3.18.1

## v3.18.0 - 2026-09-04

<!-- verified-sha: dc2019fedd3b667c63fbfdd8d4bdc40704af5bc7 -->
### Fixed

**A migration whose table name arrived as a parameter was not checked at all.** With both the table and the definition handed to a private helper, nothing at the `Schema::table()` call said which table it altered, so the rule never learned it was looking at an outlier and reported nothing:

```php
$this->addColumn('video_sessions', 'locale', fn (Blueprint $table) => $table->string('locale', 8));

private function addColumn(string $table, string $column, Closure $definition): void
{
    if (Schema::hasColumn($table, $column)) {
        return;
    }

    Schema::table($table, $definition);
}
```
A column added to a 74.6M-row table without `->instant()` passed in silence. The call is now read as the invocations it performs: each call site pairs the table it passes with the definition it passes, so the outlier is reported and an ordinary table in the same helper is not. A parameter a call site omits resolves through its default.

### Added

**Definitions held in an array the migration loops over are read.** A migration that guards each statement so a killed run can resume often keeps its columns as a map:

```php
foreach ($this->columns as $column => $definition) {
    if (Schema::hasColumn($this->table, $column)) {
        continue;
    }

    Schema::table($this->table, $definition);
}
```
The list is read when one array literal fills the property and nothing else in the class touches it. A property written twice, extended with `+=`, passed to something that mutates it, or holding an entry that is not a closure written there reports `hihaho.database.uncheckableSchemaChange` instead. So does a loop that reassigns its own value variable, and a helper nothing in the class calls. Nested loops reusing a variable name resolve to the innermost binding. An array that is statically empty reports nothing, since the loop runs nothing.

### Notes

Backward compatible; `outlierTables` is still empty by default. Migrations that pass the table name to a helper were previously unchecked, so expect findings there on the first run after upgrading.

The rule's collaborator classes are marked `@internal`. They exist to serve the rule and are constructed from `extension.neon`; their constructors and method signatures change with the rule.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.17.0...v3.18.0

## v3.17.0 - 2026-09-03

<!-- verified-sha: d03e47eb469a15667f5e96ca71f113f593b61263 -->
### Fixed

**`SlowMigrationDdlRule` missed migrations that pass their definition through a helper.** A migration that guards each statement so a run killed by the deploy hook can resume tends to factor the guard into a private method, which leaves `Schema::table()` holding a parameter rather than a literal closure:

```php
$this->addIndex(self::LEARNER_ID_INDEX, fn (Blueprint $table) => $table->index('external_learner_id', self::LEARNER_ID_INDEX));

private function addIndex(string $index, Closure $definition): void
{
    if (Schema::hasIndex($this->table, $index)) {
        return;
    }

    Schema::table($this->table, $definition);
}
```
3.16.0 walked literal closures only, so it reported nothing here — including index builds on an outlier table, the shape the rule exists to catch. The parameter is now traced back to the helper's own call sites, matching named arguments by name and positional ones by position, so two helpers altering two tables stay apart.

### Added

**`hihaho.database.uncheckableSchemaChange`.** A `Schema::table()` on an outlier whose definition still cannot be read — built elsewhere, or handed in from outside the class — is reported rather than passed over, on the same reasoning as `hihaho.database.unresolvableAlterTarget`. A rule that cannot check something must not look like a rule that checked it and found nothing.

### Notes

Backward compatible; `outlierTables` is still empty by default. Projects already on 3.16.0 should expect more findings on migrations that use helper methods — those operations were previously invisible, not absent.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.16.0...v3.17.0

## v3.16.0 - 2026-09-03

<!-- verified-sha: 3980f3881a9b2b938526c80072a862fbc9f10e7a -->
### Added

**`SlowMigrationDdlRule` — block DDL a migration cannot run instantly on a very large table.** On a table of tens of millions of rows, `ADD INDEX` and `ADD FOREIGN KEY` run under `ALGORITHM=COPY`: MySQL rebuilds the table and holds an exclusive metadata lock for the duration, queueing every write behind it. Inside a deploy hook with a timeout and automatic retries, one deploy stacks several of those rebuilds on the busiest table in the system.

The rule reports these shapes on the tables a project declares as outliers, under five identifiers:

| Shape | Identifier |
|---|---|
| `->index()`/`->unique()`/`->fullText()`/`->spatialIndex()`/`->foreign()`/`->constrained()`/`->after()`/`->change()` | `hihaho.database.slowMigrationDdl` |
| `timestamps()`/`softDeletes()`/`morphs()` and their variants, which return `void` and cannot assert the algorithm | `hihaho.database.slowMigrationDdl` |
| a column add or `dropColumn()` without `->instant()` | `hihaho.database.migrationColumnWithoutInstant` |
| a raw `ALTER TABLE` without `ALGORITHM=INSTANT` | `hihaho.database.rawAlterWithoutInstant` |
| a raw `ALTER TABLE` whose target cannot be read statically | `hihaho.database.unresolvableAlterTarget` |
| `Schema::rename()`/`drop()`/`dropIfExists()` | `hihaho.database.outlierTableDestructiveSchemaCall` |

```neon
parameters:
    outlierTables:
        - video_sessions
```
```php
Schema::table($this->table, function (Blueprint $table): void {
    $table->index('external_learner_id');       // reported — rebuilds the table
    $table->string('external_learner_id', 255); // reported — no ->instant()
    $table->string('locale', 8)->instant();     // fine — MySQL rejects what it cannot apply instantly
});
```
Laravel's `ColumnDefinition::instant()` compiles to `algorithm=instant`, so asserting it makes MySQL refuse an operation it cannot apply instantly instead of silently rebuilding the table. Index and foreign-key work belongs in a job run outside the deploy.

Only creation calls are flagged. `dropIndex()` and `dropForeign()` are left alone, because flagging them pushes authors to write migrations that cannot roll back. A new table may point a foreign key **at** an outlier — the new table is empty, so it costs nothing — and a raw statement is keyed on the table it alters, not on any mention of the name.

An `ALTER TABLE` whose target cannot be resolved to a literal is reported under its own identifier rather than passed over: the rule cannot tell whether it touches an outlier, and "cannot tell" must not render as "safe".

The table name is read off the migration's own class declaration rather than through the type engine. A typed `private string $table = 'video_sessions'` infers as `string` and an interpolated statement as `non-falsy-string`, so both literals the check depends on are gone by the time types are resolved; property and class-constant defaults are read from the AST instead, and interpolated statements are flattened with those values substituted.

### Notes

Backward compatible. `outlierTables` is empty by default, so the rule reports nothing until a project measures its own row counts and lists its tables. Migrations are usually outside a project's analysed `paths`; the rule reports nothing on them until `database/migrations` is added.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.15.2...v3.16.0

## v3.15.2 - 2026-08-21

<!-- verified-sha: 2db1d510d0dd3fbd6a96748102d0bbc6dfb66761 -->
### Fixed

- The positional-flag rules (`PositionalFlagArgument*`, the Combined rules, and the named-argument manifest collector) no longer stay silent when the receiver resolves to an intersection or union type. Previously any multi-member receiver was skipped outright, hiding real violations; now the rules resolve the method across every member that declares it and only decline on genuine ambiguity — no declarer, a vendor-declared or variadic declarer, or declarers that disagree on the flag parameter's name. Surfaced by a differential comparison against real-world usage.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.15.1...v3.15.2

## v3.15.1 - 2026-08-17

<!-- verified-sha: aa1305be8ce56072d58f858b6c3a4d8db1b73a22 -->
A nullsafe call with a trailing bare flag was reported twice, so any project using `?->` saw duplicate errors — and duplicate suppressions were needed to silence them. One `@phpstan-ignore` per call site is now enough.

### Fixed

- `$obj?->method(..., true)` no longer produces two identical `hihaho.conventions.positionalFlagArgument` errors. PHPStan dispatches a synthetic `MethodCall` for the non-null branch of a nullsafe call, which `CombinedMethodCallRule` picked up alongside `PositionalFlagArgumentNullsafeMethodCallRule`. A plain `->` call further along a nullsafe chain is still flagged.

### Internal

- Removed the abandoned `rector/type-perfect` dev dependency. `tomasvotruba/type-coverage` 2.3 absorbed its rules under the same namespace, so having both registered the same service twice and PHPStan aborted before analysing. The same rules and `type_perfect` settings remain in effect.

**Full changelog:** https://github.com/hihaho/phpstan-rules/compare/v3.15.0...3.15.1

## v3.15.0 - 2026-07-28

<!-- verified-sha: 4fafc86cb9e719d86102a0c9504ec09351481e55 -->
### Added

**`TraitRequiresInterfaceRule` — require the interface that goes with a trait.** PHP cannot make a trait require an interface, so a trait and the contract it is meant to satisfy drift apart silently: a class picks up the trait's methods and nothing breaks at runtime, but every tool that identifies such classes **by interface** — other rules, dynamic return type extensions, translation scanners — quietly skips it. The rule reports a class or enum that uses a configured trait without implementing the paired interface:

```neon
parameters:
    traitRequiresInterface:
        App\Enums\Concerns\HasLocalization: App\Enums\Contracts\LocalizedEnumContract
        App\Enums\Concerns\SideMenu: App\Enums\Contracts\SideMenuContract
```
```php
enum PortalPdfState: string          // reported — has localizationKey(), invisible to the contract
{
    use HasLocalization;
}

enum ActionType: int implements BaseActionType   // fine — BaseActionType extends the contract
{
    use HasLocalization;
}
```
Both sides resolve through reflection rather than the text of the `implements` clause, so an interface inherited through an intermediate interface or a parent class counts as implemented, and a trait reached through another trait or a parent class counts as used. Traits and interfaces are never flagged themselves. Names match case-insensitively, as PHP does. Identifier: `hihaho.conventions.traitRequiresInterface`.

A configured name that does not exist, or is not of the expected kind (trait on the left, interface on the right), aborts the analysis instead of matching nothing — a typo in the config cannot turn the rule into a silent no-op.

### Notes

Backward compatible. `traitRequiresInterface` is empty by default, so the rule reports nothing until a project configures its own pairs.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.14.0...v3.15.0

## v3.14.0 - 2026-07-07

<!-- verified-sha: 4c9bc898792c20b79bcdb7ef2e18043bf18fcd20 -->
### Added

**`NoEloquentWithPropertyRule` — flag a model-level `$with`.** Declaring a non-empty `$with` on an Eloquent `Model` eager-loads its relations on **every** query for that model — globally and invisibly, whether or not the caller needs them — which quietly inflates the query count across every endpoint that touches the model. The rule reports such declarations so relations get loaded explicitly at the call site instead:

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Interaction extends Model
{
    protected $with = ['chapters'];  // reported — eager-loads on every query
}

// Load where actually needed:
Interaction::query()->with('chapters')->get();
$interaction->loadMissing('chapters');
```
An explicit empty `$with = []` (which restates Eloquent's own default and eager-loads nothing) is not flagged, and a `$with` property on any non-`Model` class is ignored. Detection keys off the declaring class being a `Model` subclass, so intermediate/abstract base models are covered transitively. Identifier: `hihaho.conventions.noEloquentWithProperty`.

### Notes

Backward compatible — the rule is additive and reports only on Eloquent models that declare a non-empty `$with`. Adopting projects with existing `$with` usage can baseline the identifier and migrate to call-site eager loading incrementally.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.13.0...v3.14.0

## v3.13.0 - 2026-06-22

<!-- verified-sha: 2eb0b0a9cf1b43558266fa005ec7f524913a97d9 -->
### Added

**`static`/`$this`/`self` return markers for `stubbedMethods`.** A stubbed method's return type can now be `static`, `$this`, or `self`, which bind to the receiver instead of being parsed as a PHPDoc type string. This makes stubbed **fluent** methods — a `$this`-returning macro, a chainable Nova field method — keep their chain typed instead of widening to a bare string:

```neon
parameters:
    stubbedMethods:
        Laravel\Nova\Fields\Number:
            onlyOnExport: '$this'   # Number::make(…)->onlyOnExport()->sortable() stays typed
```
`static`/`$this` follow the receiver (late static binding) and `self` is the configured class; any other value is parsed by the PHPDoc type-string resolver exactly as before. Method matching stays exact-class, so existing `stubbedMethods` behaviour is unchanged. This closes the gap where self-returning framework methods couldn't be expressed as a fixed type string and had to stay baselined.

### Notes

Backward compatible — only the three marker strings change how they resolve; every other configured return type behaves as before, and the parameter is still empty by default. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.12.0...v3.13.0

## v3.12.0 - 2026-06-22

<!-- verified-sha: 33f1f027b1c3ec89e734692357591b5d4ef1a63f -->
### Added

**Implicit route-model binding typing.** The route-model binding extension now also resolves Laravel's *implicit* bindings — the ones derived from a controller's type-hint, with no `Route::model()`/`Route::bind()` declaration. This retires the remaining `route('x')` + `assert($x instanceof Model)` pairs for parameters that are only bound implicitly.

It works **statically** — no `route:list` manifest, and it never boots your application — by parsing the route files you list in the new `routeFiles` parameter (off by default, layered after the explicit provider bindings):

```neon
parameters:
    routeFiles:
        - routes/web.php
        - routes/api.php
```
For each `Route::<verb>('uri/{param}', Action)` — an invokable `Controller::class` or a
`[Controller::class, 'method']` — it reflects the action parameter Laravel would bind to each route parameter (matched by name or `Str::snake()`, exactly as the framework's `ImplicitRouteBinding` does), keeps its type when it's a `Model`, and unions across every route that declares the parameter. Explicit provider bindings take precedence.

It is fail-safe: closures, group-level controllers, `Route::resource`, non-model type-hints, and unreadable files are skipped, leaving the default type — it never mis-types. The non-null over-claim and `{param?}` caveat are the same as for explicit bindings (documented in the README).

### Notes

Backward compatible — the implicit resolver is inert until `routeFiles` is set, and only narrows a previously-broader type. No new runtime dependency. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.11.2...v3.12.0

## v3.11.2 - 2026-06-22

<!-- verified-sha: 5d8aaf5c37f0d6627410b831d13a277a1509d222 -->
### Documentation

Added two adoption notes to the README, both surfaced by real-world adoption of the type extensions:

- **Relation-existence closures** — returning the narrowed builder from a `whereHas`/`has` callback (`fn ($q) => $q->where(...)`) trips a `return.type` covariance error, because `Builder<TModel>` is invariant. Use a `void` block closure; the callback constrains the query in place and the return value is ignored at runtime.
- **Route-model bindings** — once `route('x')` is typed as the bound model, existing `assert($x instanceof Model)` / `instanceof` guards after it become "always true" redundant-condition errors (it is an expression-type resolver, so `treatPhpDocTypesAsCertain: false` does not soften them). Adopting `routeBindingProviders` is therefore a one-time assert-removal sweep; keep only the guards on routes that may legitimately lack the parameter.

No code or behavior change — the extensions are unchanged. Test fixtures were broadened to cover the full relationship-existence method family and a `Route::bind()` closure with a built-in (non-model) return type.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.11.1...v3.11.2

## v3.11.1 - 2026-06-22

<!-- verified-sha: e06e0f460b4dcc529057b151f0f462ba397e5e49 -->
### Fixed

**Route-model binding typing now works under larastan.** In v3.11.0 the `RouteBindingReturnTypeExtension` found no bindings in a larastan-enabled project — that is, every real Laravel application — so `$request->route('x')` stayed `object|string|null` even with `routeBindingProviders` configured. Two causes, both masked because the extension's own tests didn't run with larastan installed:

- larastan ships its own `Request::route()` return-type extension that returns a broad `object|string|null`, and PHPStan unions the results of all dynamic method-return extensions — so the broad type absorbed the bound model. The extension is now an expression-type resolver, which PHPStan consults first and short-circuits, so the bound model wins.
- The default analysis parser does not reliably expose facade static calls once larastan is loaded. Provider sources are now parsed with the simple direct parser plus an explicit name-resolution pass.

A regression test that runs with larastan loaded now guards both, so this can't regress silently. There is no change to the public configuration or behavior — `routeBindingProviders` works exactly as documented.

### Notes

If you adopted v3.11.0 and saw `route()` calls stay `object|string|null` under larastan, upgrade to v3.11.1 — no configuration change is needed.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.11.0...v3.11.1

## v3.11.0 - 2026-06-22

<!-- verified-sha: 41c9213cb43cf8faeb79abea414c37f8de23ad24 -->
### Added

**Route-model binding typing.** A new `RouteBindingReturnTypeExtension` types `$this->route('x')` and `$request->route('x')` as the model bound to route parameter `x`, read from your application's route-service providers. Laravel types `route()` as `object|string|null`, so resolving a bound model normally needs an `assert($model instanceof Video)` after every call — and the parameter name doesn't reveal the model (`video_id` → `Video`, `container` → `VideoContainer`). The extension reads `Route::model('x', M::class)` and `Route::bind('x', fn (): M => …)` from the configured providers and returns the bound type, so the assert is no longer needed while a wrong assignment still fails.

It is opt-in via the new `routeBindingProviders` parameter — empty by default, so nothing is narrowed until you list your providers:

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
The closure parameter needs no annotation. The extension covers the relationship-existence call forms (`Route::model` and `Route::bind`), nullable (`?M`) and `M|null` union bind return types, class-constant parameter names (`Route::model(RouteParams::VIDEO, …)`, including typed constants), and providers whose `boot()` is inherited from a base class. It is conservative where the bound type isn't guaranteed: `route()` with no argument (returns the `Route` object), a default argument, a dynamic name, or an unknown parameter keeps its default type; `Route::bind()` closures without a return-type hint and `Route::model()` bindings with a missing-model callback are skipped.

A bound parameter is typed as the non-null model, matching the intent of the asserts it replaces. This drops `null` when the current route doesn't carry the parameter (an optional `{param?}` segment, or shared middleware reached from routes without it), so apply it to code reached only via routes that define the parameter and keep an explicit null check where a request may legitimately lack it. The README documents the full scope.

### Notes

This release adds `illuminate/http` to the package's runtime requirements — the extension references `Illuminate\Http\Request` directly. Every Laravel project already has it, so installs are unaffected in practice.

Backward compatible — the extension is inert until `routeBindingProviders` is configured, and only narrows a previously-broader type. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.10.0...v3.11.0

## v3.10.0 - 2026-06-22

<!-- verified-sha: f9fed69a36a3123273885f216301843ee9061287 -->
### Added

**Relation-existence closure builder typing.** A new `RelationExistenceClosureBuilderParameterExtension` types the closure passed to Eloquent's relationship-existence methods — `whereHas`, `orWhereHas`, `whereDoesntHave`, `orWhereDoesntHave`, `has`, `orHas`, `doesntHave`, `orDoesntHave` — as the *related* model's builder. Laravel types the callback as `Closure(Builder<TRelatedModel>)` but binds `TRelatedModel` from the `Relation<…>|string $relation` parameter, so when the relation is passed as a string (the normal case) PHPStan can't bind it and falls back to `Builder<Model>`. Under `checkModelProperties` that made every `->where(RelatedModel::SOME_COLUMN)` inside the closure fail on perfectly valid columns, forcing a baseline entry or a per-site annotation.

```php
/** @param Builder<User> $query */
public function scopeWithPublishedPosts(Builder $query): void
{
    // $q is Builder<Post> — Post::PUBLISHED resolves instead of erroring against base Model.
    $query->whereHas('posts', fn (Builder $q) => $q->where(Post::STATUS, Post::PUBLISHED));
}
```
The extension is registered automatically — no configuration, and the closure needs no annotation: a bare `Builder` hint is narrowed in place and arrow functions are preserved. It also handles dotted nested relations (`'posts.comments'` → `Builder<Comment>`), calls on a relation (`$user->posts()->whereHas(...)`), custom builder subclasses, named arguments, and related models with a custom builder (Laravel's `HasBuilder` trait or an overridden `newEloquentBuilder()`) — those keep their builder type so relation-specific builder methods inside the closure still resolve.

It fails safe: when the model or relation can't be proven (a dynamic relation name, an unknown relation), the default typing stands. The extension only ever narrows a previously-broader type — a genuinely wrong column on the correct related model still fails.

### Notes

This release adds `illuminate/database` to the package's runtime requirements — the extension uses Eloquent's builder and relation types directly. Every Laravel project already has it, so installs are unaffected in practice.

Backward compatible in the analysis sense — the extension only narrows a previously-broader type. Because the narrower type is more precise, projects using `checkModelProperties` may see previously-hidden type errors surface inside relation closures; these are real findings, not regressions. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.9.0...v3.10.0

## v3.9.0 - 2026-06-21

<!-- verified-sha: 3bc5796dd436e9f4124dc471e677db14292ebd23 -->
### Added

**Collection `values()->all()` list typing.** A new `CollectionListAllReturnTypeExtension` types `->values()->all()` on a `Collection` or `LazyCollection` as `list<TValue>` instead of `array<int, TValue>`. Laravel types `values()` as `static<int, TValue>` and `all()` as `array<TKey, TValue>`, neither of which carries PHPStan's list marker — so a method declared `@return list<T>` was forced to wrap the chain in `array_values()` even though `values()` already re-keyed to a list at runtime. The list type is load-bearing: a non-list array is JSON-encoded as a JS object, so losing it silently breaks frontend consumers that expect an array.

```php
/** @return list<int> */
public function ids(Collection $users): array
{
    return $users->map(fn (User $user): int => $user->id)->values()->all(); // list<int>, no array_values()
}
```
The extension is registered automatically — no configuration. Two guards keep it sound: detection is syntactic (the receiver must be a direct `->values()` call, so a chain split across variables is left alone rather than guessed), and the receiver must be a `Support\Collection`/`LazyCollection` or subclass — so Eloquent collections benefit while a bare `Enumerable` or a custom implementation with unknown key semantics is never narrowed. Only `values()` is handled; `flatten()`, `collapse()`, and `flatMap()` are deliberately excluded because Laravel doesn't reliably type them as lists.

### Notes

Backward compatible — the extension only narrows a previously-broader type, so existing analysis stays valid and any redundant `array_values()` wrappers can be dropped at your own pace. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.8.0...v3.9.0

## v3.8.0 - 2026-06-21

<!-- verified-sha: d68150cd4684be34251cda73d7a6e85d2eec2b98 -->
### Added

**Stubbed-methods reflection extension.** A new `StubbedMethodsClassReflectionExtension` teaches PHPStan about **instance** methods that exist at runtime but not in reflection — Faker custom providers (added via `__call`) and Laravel macros. Without it, calls to these resolve to "undefined method" and have to be baselined, which also masks genuine typos. With it, the configured methods resolve to their declared return type while a misspelled name still fails analysis.

Configure it per project via the new `stubbedMethods` parameter, a map of `class name => (method name => return type)`:

```neon
parameters:
    stubbedMethods:
        Faker\Generator:
            videoTimeInMilliseconds: int
            validPassword: string
        Illuminate\Testing\TestResponse:
            assertSeeLivewire: Illuminate\Testing\TestResponse
```
Return types are parsed with PHPStan's type-string resolver, so any valid PHPDoc type works (`string`, `array<int, int>`, a class name for chainable assertions, etc.). Stubbed methods accept any arguments — only the method name and its return type are modelled. Statically-called methods (e.g. facade `__callStatic`) are out of scope.

### Notes

Backward compatible — `stubbedMethods` is empty by default, so the extension resolves nothing until a consuming project configures it. Existing analysis is unchanged. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.7.0...v3.8.0

## v3.7.0 - 2026-06-16

<!-- verified-sha: db202f2fa990b99b081479507d698dbeac9e88e6 -->
### Added

**Nested manifest output paths.** The named-argument manifest producer now creates its output file's parent directory when it does not exist, so `outputPath` may point at a nested location such as `.config/named-arguments-manifest.json`. Previously a nested path silently failed to write unless the directory was created by hand, since `file_put_contents` does not create intermediate directories.

### Notes

Backward compatible — a flat `outputPath` (the existing default) behaves exactly as before. Only consumers of the opt-in `named-argument-manifest.neon` producer are affected; the CI-gate rules are unchanged. Update in place. Pair this with `NamedArgumentFromManifestRector::MANIFEST` set to the same path on the rector-rules side.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.6.1...v3.7.0

## v3.6.1 - 2026-06-14

<!-- verified-sha: 344342dd545e9041023752650cf734e5d18cc55f -->
### Changed

**Faster positional-flag analysis.** To report an opaque positional `true`/`false`/`null` argument, the rule resolves the corresponding parameter name. When the called method has a single signature — the overwhelmingly common case — it now reads that name straight from the signature instead of running PHPStan's argument-based variant selection (overload resolution plus, for generic methods, template-type inference from the call's arguments), which produced the same name. The per-call flag check also drops a small array allocation. The flag check runs on every method, static, constructor, and nullsafe call, so this trims work across the hottest path in the extension.

### Notes

Internal performance optimization only — no rule behavior, error identifier, public API, or configuration changed. The same call sites are flagged with the same messages. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.6.0...v3.6.1

## v3.6.0 - 2026-06-14

<!-- verified-sha: e473a1b11e69d39630375b500232e3505bf9af25 -->
### Added

**Nullsafe method calls are now covered by the positional-flag rule and the manifest.** A bare `true`/`false`/`null` flag passed positionally to a first-party nullsafe call — `$user?->profile->setActive('name', true)`, common with nullable Laravel relations — was previously skipped. It is now flagged (`PositionalFlagArgumentNullsafeMethodCallRule`) and collected into the named-argument manifest, alongside the existing method, static, and constructor coverage. The receiver resolves the same way as a plain method call (a nullable receiver collapses via `removeNull`).

### Changed

`hihaho.conventions.positionalFlagArgument` now reports nullsafe call sites. On an existing codebase this surfaces additional findings on `$obj?->method(..., flag)` calls — baseline them if noisy, or name the arguments.

### Fixed

The named-argument manifest now keys deduplication on the call-site position rather than record content. PHPStan visits a nullsafe call in both its null and non-null scopes, so the collector emits two records for one site; the previous content-based key would also have collapsed two genuinely distinct same-line calls that share a signature (`$a?->m('x', true); $b?->m('y', true)`), dropping a real site from the manifest. Both cases are now correct — one record per actual call.

### Notes

The flag-scope widening only adds nullsafe call coverage; no public API or configuration changed. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.5.0...v3.6.0

## v3.5.0 - 2026-06-14

<!-- verified-sha: cef4ad0a63ae559df4a03ea5f8f2d1ba68ec4411 -->
### Added

**Named-argument manifest producer** (opt-in). rector-rules' `NamedArgumentFromManifestRector` names positional `true`/`false`/`null` flags at call sites whose receiver only resolves under larastan — the sites bare-PHPStan auto-fixers can't reach. It is inert without a JSON manifest, which this package now produces. Include the opt-in extension and run analysis in a larastan-equipped project:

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
`vendor/bin/phpstan analyse` then writes `named-arguments-manifest.json` — the positional-flag detection emitted as records (`{file, line, method, argIndex, paramName, value}`) instead of errors, raising no CI errors. It is a PHPStan Collector, not an error formatter, so it is independent of the gate rules and **unaffected by your baseline** — baselined sites still appear in the manifest, and it never touches `--error-format`.

### Changed

**`hihaho.conventions.positionalFlagArgument` now flags a bare flag on any named parameter, not only `bool`/`?bool`.** The convention treats a bare `null`/`true`/`false` as opaque regardless of the parameter's type, and the sister rector fixer names them without a type check. The previous `bool`/`?bool` guard excluded exactly the `?Object`/`mixed` sites the manifest exists to cover, so it has been dropped — the rule (and the manifest) are now faithful to the convention and to the fixer's coverage.

On an existing codebase this surfaces additional findings (a bare `null` passed positionally to, say, a `?SomeObject` parameter). Baseline them if noisy, or name the arguments. The gate remains on the resolved member's **declaring** class, so inherited vendor methods are still never flagged.

### Internal

- Rule-detection logic consolidated into shared traits and the combined per-node rules, with direct test coverage for the registered combined rules. No behaviour change.

### Notes

No public API or configuration removed; the manifest producer is opt-in and the flag-scope change only widens an existing rule. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.4.1...v3.5.0

## v3.4.1 - 2026-06-14

<!-- verified-sha: 924ca678ac153250e08f20a803f17e2950d0f51f -->
### Fixed

**Mixed-case `request()` helper calls are now detected** (`hihaho.validation.noUnsafeRequestHelper`). The combined function-call rule quick-rejected on the case-sensitive function name, so a mixed-case global call such as `\REQUEST('key')` slipped past the unvalidated-request-helper check even though PHP resolves it to the same `request()` helper. The quick-reject is now case-insensitive on the last name segment, matching the rest of the check. Conventional `request('key')` calls were already flagged and are unaffected.

### Internal

The six checks that were duplicated between each single-responsibility rule and its registered combined counterpart now live in shared traits, called by both, so the two can no longer drift. The registered combined rules also gained direct test coverage — previously every test exercised an unregistered standalone rule, leaving the rules that actually ship untested. No rule identifiers, configuration keys, or public constructor signatures changed.

### Tests

Suite: 205 tests / 261 assertions (up from 103), adding direct coverage for the three registered combined rules across every merged concern.

### Notes

The `request()` fix detects a shape not previously caught, so a codebase using mixed-case helper calls in the configured namespaces will see new findings on upgrade. Each is a genuine unvalidated-request read; address it or baseline it (`vendor/bin/phpstan analyse --generate-baseline`). No public API or configuration changed — update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.4.0...v3.4.1

## v3.4.0 - 2026-06-13

<!-- verified-sha: 92b67121077aaad66856477d01229a655b3b32db -->
### Added

**Positional flag-argument rule** (`hihaho.conventions.positionalFlagArgument`) — flags a bare `true`/`false`/`null` literal passed **positionally** as the last argument of a **first-party** method, static, or constructor call. A positional `setActive('name', false)` hides what the flag means; naming it — `setActive('name', active: false)` — makes the call self-documenting. Three node types are covered: `PositionalFlagArgumentMethodCallRule`, `PositionalFlagArgumentStaticCallRule`, and `PositionalFlagArgumentConstructorRule`.

It pairs with [rector-rules'](https://github.com/hihaho/rector-rules) `FirstPartyFlagArgumentToNamedRector`: rector rewrites the flags it can resolve with bare PHPStan, and this rule flags the rest in a larastan-equipped app — including receivers (generic or inherited properties) that rector cannot resolve. rector rewrites; this rule gates.

Scope is deliberately tight in this first version: the last argument only, and only when every argument is positional (no named or spread args); the matched parameter must be `bool`/`?bool` and not variadic; and the gate is on the **declaring** class of the resolved member, so an `App\` class inheriting a vendor method is not flagged against vendor-declared parameter names. Callee namespaces are configurable under `positionalFlagArgument.firstPartyNamespaces` (default `App`, `Database\Factories`, `Tests`).

### Changed

**Dropped Laravel 11 support.** `illuminate/support` is now `^12.0||^13.0` (was `^11.31|^12.0|^13.0`) and `orchestra/testbench` is `^10.0||^11.0`. Laravel 11 can no longer be exercised on the test matrix: every `laravel/framework` v11 release carries an unpatched Packagist security advisory (CVE-2026-48019) with no patched v11 release, which Composer's advisory blocking rejects — so a Laravel 11 install no longer resolves.

This is **not a breaking change** for consumers. Tightening the constraint only narrows which release installs; Composer keeps a Laravel 11 project on the last compatible release (3.3.x) with no install error. Upgrade to Laravel 12 or 13 to receive this release.

### Tests

Suite: 103 tests / 131 assertions. The new rule ships with method/static/constructor coverage including the precision guards (non-bool nullable parameters, inherited vendor methods, variadic parameters, named and spread arguments).

### Notes

The flag rule fires on a pattern not previously analysed, so on an existing codebase it will surface new findings. Generate a baseline (`vendor/bin/phpstan analyse --generate-baseline`) and work it down — each hit is a bare flag that reads better named.

No public API or configuration removed. Update in place (or stay on 3.3.x if you are still on Laravel 11).

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.3.0...v3.4.0

## v3.3.0 - 2026-06-13

<!-- verified-sha: d3a9e1685ad4e9f746619f26c60f794e1d64c3ee -->
### Added

**`UnvalidatedFormRequestFieldRule`** (`hihaho.validation.unvalidatedFormRequestField`) — flags reading a request field inside a `FormRequest` when that field's key is never declared in the same class's `rules()`. It is the inverse of `NoUnsafeRequestDataRule`: the existing request rules exempt `$this` reads inside a `Request` subclass, and this rule covers that gap from the other side. A `FormRequest` that reads `$this->boolean('submit_redirect')` while `rules()` only validates other keys silently consumes unvalidated input; this catches it at analyse time.

Sourced from real-world adoption — the densest recurring review nit on `FormRequest`-heavy controllers.

The rule is high-precision and bails to a skip rather than risk a false positive:

- It resolves only a literal `return [...]` array in `rules()`. A conditional return, a spread, `array_merge()`, a returned variable, or any non-literal key marks the class opaque and skips it.
- It skips any class that overrides `prepareForValidation()`, `validationData()`, or `all()` anywhere in its hierarchy (including a shared base class or trait), since those rewrite the validated data. Framework defaults inherited by every `FormRequest` are not treated as overrides.
- `rules()` inherited from a base class is followed to where it is declared; reads from a trait method are resolved against the using class.
- Nested keys match on their root segment, so a rule for `address.street` validates a read of `address`.

The accessor list — the single-key readers it inspects (`input`, `get`, `query`, `post`, `string`, `str`, `integer`, `boolean`, `float`, `json`, `array`, `collect`, `date`, `enum`, `enums`, `file`) — is configurable under `unvalidatedFormRequestField.accessors`. The rule reuses `noUnsafeRequestData.namespaces` / `excludeNamespaces` for scoping. It is registered through the combined single-dispatch method-call rule, so it adds no extra per-node dispatch overhead.

### Tests

- `tests/Rules/Validation/UnvalidatedFormRequestFieldRuleTest.php` with 19 cases and 18 fixtures covering: flagged unvalidated reads across every accessor, validated and root-segment-validated keys, empty `rules()`, a missing `rules()` method, conditional / `array_merge` / variable / spread `rules()`, an overridden `prepareForValidation()` (direct and inherited from a base), inherited base-class `rules()`, a read from a trait method, dynamic keys, a same-named method on a non-`FormRequest`, and out-of-namespace classes.

Suite: 96 tests / 122 assertions.

### Notes

The rule is opt-in only in the sense that it fires on a previously unanalysed pattern; on existing codebases it will surface new errors for `FormRequest` fields read outside `rules()`. Generate a baseline (`vendor/bin/phpstan analyse --generate-baseline`) and work it down — each hit is either a missing rule, a typo'd key, or a field that should be validated.

No public API or configuration removed. Update in place.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.2.0...v3.3.0

## v3.2.0 - 2026-06-09

<!-- verified-sha: c625a78716405a255caef2bf1f05153715b08bb8 -->
### Performance

Rule dispatch overhead is now negligible (~0ms) across all three node types.

Previously each PHPStan node visit dispatched to multiple independent rule classes. This release merges related rules into three combined rules — one per node type — so PHPStan pays a single dispatch cost regardless of how many checks run on that node.

| Node type | Before | After |
|-----------|--------|-------|
| `FuncCall` | 3 rule classes dispatched | 1 (`CombinedFuncCallRule`) |
| `MethodCall` | 2 rule classes dispatched | 1 (`CombinedMethodCallRule`) |
| `StaticCall` | 3 rule classes dispatched | 1 (`CombinedStaticCallRule`) |

Additional micro-optimisations applied across the board:

- Early namespace checks placed before any reflection or type-resolution calls
- `in_array` hot-path lookups replaced with `isset` on pre-built hash maps
- Facade class reflection cached per constructor (StaticChainedNoDebugInNamespaceRule)
- `ObjectType` comparison result cached per class name (NoUnsafeRequestDataRule)
- Static `ReflectionClass` cache added (OnlyAllowFacadeAliasInBlade)
- `->name` direct property access used instead of `->toString()` where applicable
- `getLast()` pre-filter added to skip `strtolower` on non-matching calls (NoUnsafeRequestFacadeRule)

All rule identifiers, configuration parameters, and public API are unchanged — this is a drop-in upgrade.

### Internal

- Deduplicated `isDebugHelperMethodCall` by moving it to `BaseNoDebugRule`; `FUNCTION_DEBUG_STATEMENTS` and `METHOD_DEBUG_STATEMENTS` promoted to `protected` so combined rules derive quick-reject lookups from the single authoritative source.
- CI: `L^11.31` matrix legs marked `continue-on-error` while Packagist security advisories on all `laravel/framework` v11 releases prevent `orchestra/testbench v9.x` from resolving. Laravel 12 and 13 legs are unaffected and remain the authoritative CI gate.
- Migrated from `sandermuller/package-boost` to `sandermuller/package-boost-php ^1.0` + `sandermuller/boost-skills ^2.4`.

### What's Changed

* Update CHANGELOG for v3.1.1 and v3.1.2 by @SanderMuller in https://github.com/hihaho/phpstan-rules/pull/46
* Bump peter-evans/create-pull-request from 7.0.8 to 8.1.1 by @dependabot[bot] in https://github.com/hihaho/phpstan-rules/pull/47
* Update sandermuller/package-boost requirement from ^0.9 to ^0.11 by @dependabot[bot] in https://github.com/hihaho/phpstan-rules/pull/48
* Update sandermuller/package-boost requirement from ^0.11 to ^0.15 by @dependabot[bot] in https://github.com/hihaho/phpstan-rules/pull/49
* Bump shivammathur/setup-php from 2.37.0 to 2.37.1 by @dependabot[bot] in https://github.com/hihaho/phpstan-rules/pull/50

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.1.2...v3.2.0

## v3.1.2 - 2026-04-22

Internal performance work on rule hot paths — every optimisation is strictly a filter-order or data-structure change. No behaviour change, no public API change, no new or removed errors, no new configuration keys. All five rules remain `final readonly class`.

- **`NoUnsafeRequestHelperRule`** — short-circuit the `ReflectionProvider::hasFunction` / `getFunction` pair with a `strtolower($node->name->getLast()) !== 'request'` pre-check. Reflection used to fire on every `FuncCall` in the configured namespaces; it now fires only on calls whose last name-segment could actually resolve to the global `request()` helper. Alias-aware: PHPStan's `NameResolver` already rewrites `use function request as X` imports to `FullyQualified('request')` before the rule runs, so `X('key')` still flags. Locked with a new `use function request as req` regression stub.
- **`NoUnsafeRequestDataRule`** — `in_array(strtolower($method), $listOf22, true)` replaced by `isset($lookup[strtolower($method)])` against a flipped `array<string, true>` built once in the constructor. `classIsRequest` no longer reconstructs `new ObjectType(Request::class)` on every call; it reuses a single instance hoisted to a private readonly property.
- **`NoUnsafeRequestFacadeRule`** — same `isset`-map treatment for unsafe methods; `strtolower(Illuminate\Support\Facades\Request::class)` hoisted to a private readonly property instead of recomputed per call; and the class-equality check (one string compare) now bails before the method-name lookup. Locked with a new `use Illuminate\Support\Facades\Request as RequestFacade` regression stub.
- **`NoInvadeInAppCode`** — `$node->name->toString()` is computed once into a local and reused across the two equality checks instead of being rebuilt twice.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.1.1...v3.1.2

## v3.1.1 - 2026-04-22

## What's Changed

* Fix update-changelog workflow + backfill v3.1.0 entry by @SanderMuller in https://github.com/hihaho/phpstan-rules/pull/45

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.1.0...v3.1.1

## v3.1.0 - 2026-04-21

### Added

- Three rules preventing unvalidated reads from `Illuminate\Http\Request` in application code:
  
  - **`NoUnsafeRequestDataRule`** — flags `MethodCall` on a `Request` or `FormRequest` receiver whose method is in `noUnsafeRequestData.unsafeMethods`. Defaults: `input`, `all`, `get`, `query`, `post`, `only`, `except`, `collect`, `string`, `str`, `integer`, `boolean`, `float`, `json`, `keys`, `fluent`, `array`, `date`, `enum`, `enums`, `file`, `allFiles`. Union-typed receivers (`Request|Other`) are flagged when any member is-a `Request`. Scope-class exemption walks the inheritance chain — custom base `FormRequest` classes are transparent. Identifier: `hihaho.validation.noUnsafeRequestData`.
  - **`NoUnsafeRequestHelperRule`** — flags the `request('key')` direct-argument helper form. Uses PHPStan's `ReflectionProvider` to resolve imports and aliases (`use function request as foo`). Error message interpolates the literal key for grep-friendly triage. Zero-argument `request()` is not flagged — chained method calls on its return are caught by `NoUnsafeRequestDataRule`. Identifier: `hihaho.validation.noUnsafeRequestHelper`.
  - **`NoUnsafeRequestFacadeRule`** — flags static calls on `Illuminate\Support\Facades\Request` (e.g. `Request::boolean('debug')`, `Request::file('attachment')`). Identifier: `hihaho.validation.noUnsafeRequestFacade`.
  
- `noUnsafeRequestData` configuration block with `unsafeMethods`, `namespaces`, and `excludeNamespaces`. `excludeNamespaces` defaults to `App\Providers` and `App\Http\Responses` — both areas receive raw `Request` via framework-dictated signatures (`RateLimiter::for(...)` closures, Fortify response contracts) with no FormRequest entry point. `App\Http\Resources` is intentionally **not** defaulted; add it in your own config if `JsonResource::toArray(Request)` reading raw request data is acceptable for your project.
  
- `ChecksNamespace::namespaceStartsWithAny()` helper for list-based namespace matching.
  

### Changed

- Raw readers on a `FormRequest` typehint in a controller are now flagged. `FormRequest` auto-validation runs on dispatch, but inherited readers still return the full unvalidated payload including keys outside `rules()`. Use `$request->validated()`, `$request->safe()`, or the array returned by `$request->validate([...])` instead. For Stringable / int / bool chaining, `$request->safe()->string('key')` mirrors `$request->string('key')` against validated input.

See [README.md](README.md#nounsaferequestdatarule) for full rule descriptions, configuration keys, and baseline categories.

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v3.0.0...v3.1.0

## v3.0.0 - 2026-04-12

Major version. Class-naming and routing conventions move to the sibling package [`hihaho/rector-rules`](https://github.com/hihaho/rector-rules) as auto-fixers. This package keeps the rules that have no auto-fix counterpart. See [UPGRADING.md](UPGRADING.md) for migration steps.

### Removed

- `Rules\NamingClasses\Commands`, `Mail`, `Notifications`, `EloquentApiResources` (and `SuffixableRule` base). Replaced by `AddCommandSuffixRector`, `AddMailSuffixRector`, `AddNotificationSuffixRector`, and `AddResourceSuffixRector` in [`hihaho/rector-rules`](https://github.com/hihaho/rector-rules).
- `Rules\Routing\SlashInUrl` and `Rules\Routing\RouteGroups`. Replaced by `NormalizeRoutePathRector` and `RouteGroupArrayToMethodsRector` in [`hihaho/rector-rules`](https://github.com/hihaho/rector-rules).
- PHP 8.2 support. Minimum is now `^8.3`.
- `illuminate/{console,http,mail,notifications,routing}` dev deps. Only `illuminate/support` remains in `require`.

### Changed

- `ChainedNoDebugInNamespaceRule` now narrows matches to methods declared by a class in the `Illuminate\` namespace. A domain class with its own `->dump()` method is no longer a false positive.
- `StaticChainedNoDebugInNamespaceRule` narrows the same way, with a `Facade` subclass fallback so `Cache::dump()` and other facades without `@method static ... dump()` annotations still flag via the `Facade::__callStatic` proxy.
- `NoInvadeInAppCode` identifier category corrected from `hihaho.debug.*` to `hihaho.generic.*` (not a debug rule).
- All rules now use `final readonly class`, `#[\Override]` on interface implementations, and explicit `@return list<IdentifierRuleError>` annotations.
- `OnlyAllowFacadeAliasInBlade` keeps `\ReflectionClass` runtime reflection deliberately. PHPStan's `ReflectionProvider` does not invoke SPL autoloaders, so static discovery would silently miss every lazy Laravel facade alias. Documented in-source.
- `extension.neon`: rules shorthand for dependency-free rules, `services:` block only for the rule that needs `ReflectionProvider` injected.

### Added

- Laravel 13 coverage in the CI test matrix. `illuminate/support: ^11.31 | ^12.0 | ^13.0` was already declared; the matrix now exercises all three.
- Rule test coverage: 44 tests across 5 rule classes. Every rule has identifier assertions, dynamic-call-edge coverage, outside-`App`/`Tests` negative cases, and regression guards for the narrowing (unknown receiver, union types, user-defined facade, unannotated Laravel facade, non-Facade aliased class).
- Rector setup: `rector/rector ^2.0` dev dep, `rector.php` with `php83` set, import-name cleanup, and composer `rector`, `format`, `qa` scripts.
- `package-boost` + `orchestra/testbench` dev deps for managing `.ai/skills/` and injecting the verification-before-completion guideline block into `CLAUDE.md` / `AGENTS.md`.
- `CHANGELOG.md` backfilled to v0.1.0 in Keep-a-Changelog format, plus `update-changelog.yml` workflow that keeps it current on future releases.
- Laravel-package README: badges, per-rule docs, and cross-link to `hihaho/rector-rules`.

### CI

- Merged `rector.yml` + `fix-php-code-style-issues.yml` into a single `auto-fix.yml` mutator (`pull_request`-only, same-repo PRs only).
- New `update-changelog.yml` (runs on release publish).
- `analyzer.yml` and `tests.yml`: path filters, concurrency with cancel-in-progress, per-tool result caching, 5-minute timeouts, matrix-injection hardening via env vars.
- All third-party actions pinned to commit SHAs.

### Quality configs

- PHPStan: `strictRules.allRules`, 100% constant type coverage, PhpStorm `editorUrl`.
- Pint aligned with `hihaho/rector-rules` sibling.
- PHPUnit: `beStrictAboutTestsThatDoNotTestAnything` and a scoped `<source>` block.

## What's Changed

- Bump shivammathur/setup-php from 2.36.0 to 2.37.0 by @dependabot[bot] in https://github.com/hihaho/phpstan-rules/pull/43
- Package modernization by @SanderMuller in https://github.com/hihaho/phpstan-rules/pull/44

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v2.2.0...v3.0.0

## v2.2.0 - 2026-03-01

### Changed

- Fix bugs, improve performance, and expand test coverage ([#41](https://github.com/hihaho/phpstan-rules/pull/41))
- Harden GitHub Actions workflow security ([#42](https://github.com/hihaho/phpstan-rules/pull/42))
- Bump `actions/checkout` from 4 to 6 ([#40](https://github.com/hihaho/phpstan-rules/pull/40))

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v2.1.0...v2.2.0

## v2.1.0 - 2025-02-26

### Added

- Laravel 12 support ([#38](https://github.com/hihaho/phpstan-rules/pull/38))

### Changed

- Bump `shivammathur/setup-php` from 2.31.1 to 2.32.0 ([#37](https://github.com/hihaho/phpstan-rules/pull/37))

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v2.0.1...v2.1.0

## v2.0.1 - 2024-12-11

### Fixed

- Handle resource collections in `Rules/NamingClasses/EloquentApiResources` ([#36](https://github.com/hihaho/phpstan-rules/pull/36))

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v2.0.0...v2.0.1

## v2.0.0 - 2024-11-27

### Added

- PHP 8.4 support and upgrade to PHPStan 2.0 ([#34](https://github.com/hihaho/phpstan-rules/pull/34))

### Changed

- Bump `shivammathur/setup-php` 2.30.5 → 2.31.1 ([#26](https://github.com/hihaho/phpstan-rules/pull/26), [#27](https://github.com/hihaho/phpstan-rules/pull/27))
- Bump `actions/checkout` 4.1.7 → 4.2.2 ([#28](https://github.com/hihaho/phpstan-rules/pull/28), [#30](https://github.com/hihaho/phpstan-rules/pull/30), [#31](https://github.com/hihaho/phpstan-rules/pull/31))

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v1.1.1...v2.0.0

## v1.2.1 - 2024-12-11

### Fixed

- Handle resource collections in `Rules/NamingClasses/EloquentApiResources` ([#36](https://github.com/hihaho/phpstan-rules/pull/36))

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v1.2.0...v1.2.1

## v1.2.0 - 2024-12-11

### Changed

- Backport v2 changes (excluding the PHPStan 2.0 upgrade) to the v1 line.

## v1.1.1 - 2024-06-19

### Added

- Rule identifiers on all rule builders ([#25](https://github.com/hihaho/phpstan-rules/pull/25))

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v1.1.0...v1.1.1

## v1.1.0 - 2024-06-18

### Added

- Rules for debug statements in app, tests, and Blade ([#23](https://github.com/hihaho/phpstan-rules/pull/23))

### Changed

- Bump `actions/checkout` 4.1.4 → 4.1.7 ([#20](https://github.com/hihaho/phpstan-rules/pull/20), [#21](https://github.com/hihaho/phpstan-rules/pull/21), [#24](https://github.com/hihaho/phpstan-rules/pull/24))
- Bump `shivammathur/setup-php` 2.30.4 → 2.30.5 ([#22](https://github.com/hihaho/phpstan-rules/pull/22))

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v1.0.0...v1.1.0

## v1.0.0 - 2024-05-02

### Added

- Class-naming convention rules (commands, mailables, notifications, Eloquent API resources) ([#1](https://github.com/hihaho/phpstan-rules/pull/1))
- Rule: disallow facade aliases outside Blade ([#18](https://github.com/hihaho/phpstan-rules/pull/18))
- Laravel 11 support ([#19](https://github.com/hihaho/phpstan-rules/pull/19))
- Laravel Pint configuration ([#3](https://github.com/hihaho/phpstan-rules/pull/3))
- GitHub Actions CI ([#2](https://github.com/hihaho/phpstan-rules/pull/2))

**Full Changelog**: https://github.com/hihaho/phpstan-rules/compare/v0.1.0...v1.0.0

## v0.1.0 - 2023-09-20

### Added

- Rule: [Slash in URL](https://guidelines.hihaho.com/laravel.html#slash-in-url)
- Rule: [Route groups](https://guidelines.hihaho.com/laravel.html#route-groups)
- Rule: `NoInvadeInAppCode` — disallows `invade()` in the `App\` namespace and requires `spatie/invade` instead of `\Livewire\invade`
