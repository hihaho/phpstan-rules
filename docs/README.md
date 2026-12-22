# hihaho/phpstan-rules documentation

Installation and requirements are in the [README](../README.md).

## Rules

- [Debug calls, `invade()` and facade aliases](rules/debug-and-helpers.md)
- [Request validation](rules/request-validation.md)
- [Positional flag arguments](rules/positional-flag-arguments.md)
- [Eloquent `$with` property](rules/eloquent-with-property.md)
- [Trait requires interface](rules/trait-requires-interface.md)
- [Unlocked Livewire id properties](rules/unlocked-livewire-id-properties.md)
- [Inheritable setting reads](rules/inheritable-setting-reads.md)
- [Slow migration DDL on outlier tables](rules/slow-migration-ddl.md)
- [Swallowed exceptions](rules/swallowed-exceptions.md)
- [Unescaped values in raw-HTML sinks](rules/unescaped-html.md)

## Presets

- [Disallowed-call presets: `Str::limit()` and file responses](presets/disallowed-calls.md)
- [Carbon strict mode](presets/carbon-strict-mode.md)
- [Artisan `PendingCommand`](presets/artisan-pending-command.md)
- [Facade spy assertions](presets/facade-spy.md)
- [Mocks of final classes](presets/final-class-mocks.md)

## Type extensions

- [Stubbed methods](type-extensions/stubbed-methods.md)
- [Collection `values()->all()` list typing](type-extensions/collection-list.md)
- [`str()` helper typing](type-extensions/str-helper.md)
- [Route-model binding typing](type-extensions/route-binding.md)
- [Relation-existence closure builder typing](type-extensions/relation-existence-closures.md)
