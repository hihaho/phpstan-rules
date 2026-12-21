# Carbon strict mode (opt-in)

`CarbonStrictModeReturnTypeExtension` removes `null` from the return type of these Carbon methods:

- `create()` and `createSafe()`
- `createFromFormat()` and `rawCreateFromFormat()`
- `createFromIsoFormat()`, `createFromLocaleFormat()` and `createFromLocaleIsoFormat()`

They return null only when strict mode is off. In strict mode, Carbon's default, an invalid value throws an exception instead. The extension is not loaded with the others; include the preset:

```neon
includes:
    - vendor/hihaho/phpstan-rules/presets/carbon-strict-mode.neon
```

PHPStan cannot check what makes this safe, so include the preset only when both hold:

- strict mode stays on globally: nothing calls `useStrictMode(false)` (on Carbon, CarbonImmutable or the `Date` facade) or sets `strictMode => false` on Carbon's default factory. A separate `new Factory(['strictMode' => false])` is fine, because calls through it are not narrowed.
- no Carbon subclass sets `$createFromFormatFunction`, which `createFromFormat()` calls first, or overrides a method these call, such as `rawCreateFromFormat()` or `isStrictModeEnabled()`

The preset checks the first condition for `useStrictMode()`: a call on a Carbon class, the `Date` facade or Laravel's `DateFactory` with any argument other than `true` is reported as `hihaho.carbon.strictModeOff`. It does not check the factory settings or the second condition.

```php
CarbonImmutable::createFromFormat('Y-m-d', $value)->isPast(); // fine
CarbonImmutable::make($value)->isPast();                     // still reported: make('') returns null
```

These keep their nullable type:

- `make()`
- calls on an expression (`$class::create()`)
- methods a subclass overrides
- `Date::` facade calls

## One-time cleanup

- A `?? throw`, `?->` or `=== null` check after a narrowed call is reported as unneeded (`nullCoalesce.expr`, `nullsafe.neverNull`, `identical.alwaysFalse`).
- With `treatPhpDocTypesAsCertain: false` these checks pass, because the native return type stays nullable.
- A closure or method that returns `?CarbonImmutable` only because of such a call gets `return.unusedType` either way.
