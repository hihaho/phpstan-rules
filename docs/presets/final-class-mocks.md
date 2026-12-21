# Mocks of final classes (opt-in)

[dg/bypass-finals](https://github.com/dg/bypass-finals) lets a test double a final class, but PHPStan still treats `FinalService&MockInterface` as impossible: it types the double as `never`, which silences every call on it, and reports `method.unresolvableReturnType` where the double is made. Without phpstan/phpstan-mockery, `Mockery::mock()` gives a bare `MockInterface` instead, which drops the class. This preset types the double as `FinalService&MockInterface` (or `&MockObject`, `&Stub` for PHPUnit), so the calls on it are checked again:

```neon
includes:
    - vendor/hihaho/phpstan-rules/presets/final-class-mocks.neon
```

It changes nothing while dg/bypass-finals is not installed. Include it only when the test run enables that package.

It covers:

- Laravel's `mock()`, `partialMock()` and `spy()`
- `Mockery::mock()` and `Mockery::spy()`
- PHPUnit's `createStub()`, `createConfiguredStub()`, `createMock()`, `createConfiguredMock()` and `createPartialMock()`
- PHPDoc types such as `@var FinalService&MockInterface $mock`

Limits:

- Narrowing such a double with `instanceof` or `assertInstanceOf()` turns it back into `never`; PHPStan already reports that assertion as always true.
- Mockery 1.6.12 and earlier declare that `shouldIgnoreMissing()`, and without phpstan/phpstan-mockery also `makePartial()`, returns the plain mock interface, which drops the class from the type.

## One-time cleanup

- Calls that `never` hid are checked now.
- Ignores for `argument.unresolvableType` or `method.unresolvableReturnType` on these doubles become unmatched.
