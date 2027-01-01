# Facade spy assertions (opt-in)

A test that spies a facade asserts with `Log::shouldHaveReceived('info')`, which PHPStan reports as `staticMethod.notFound`: the method belongs to the Mockery spy that `Log::spy()` swaps in. This preset declares `shouldHaveReceived()` and `shouldNotHaveReceived()` on every facade, with the signature and return type of `Mockery\MockInterface` (or of the phpstan/phpstan-mockery stub, when that is installed):

```neon
includes:
    - vendor/hihaho/phpstan-rules/presets/facade-spy.neon
```

```php
Log::shouldHaveReceived('info')->once()->with('Imported');  // fine
Log::shouldHaveRecieved('info');                             // still reported
Log::shouldHaveReceived('info')->onse();                     // still reported
```

- Laravel 13.50 and later declare both methods on `Facade`; in 13.50.0 with a union return type that reports `->once()` as undefined. There the preset only sets the return type, so Laravel's parameter types apply: a closure as the second argument is reported.
- Outside a test the call reaches the real facade root and fails, so the preset reports it there as `hihaho.testing.facadeSpyOutsideTests`.
- By default any file under a `tests` directory (`*/tests/*`) is a test. Patterns set in `facadeSpyTestPaths` replace that default; a relative pattern is resolved against the working directory:
  ```neon
  parameters:
      facadeSpyTestPaths:
          - tests/*
  ```
- The higher-order form, `Log::shouldHaveReceived()->info('Imported')`, is reported just as it is on a `MockInterface`; pass the method name instead.
- Mockery 1.6.13 and later declare what these methods return. Earlier releases declare `mixed`, which leaves a chained `->once()` unchecked, or, in 1.6.12, the mock itself, which reports `->twice()` as undefined. A spy assigned to a variable behaves the same way on those releases.
