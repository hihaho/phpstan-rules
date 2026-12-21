# Artisan `PendingCommand` (opt-in)

Laravel declares a test's `artisan()` as `PendingCommand|int`, so `$this->artisan('…')->assertSuccessful()` reports `method.nonObject`. `artisan()` returns the exit code only after the test turns console mocking off. This preset types `$this->artisan()` and Pest's `artisan()` as `PendingCommand`, and bans the switches.

It requires [spaze/phpstan-disallowed-calls](https://github.com/spaze/phpstan-disallowed-calls) 4.9 or later:

```neon
includes:
    - vendor/hihaho/phpstan-rules/presets/artisan-pending-command.neon
```

- It reports `withoutMockingConsoleOutput()`, Pest's helper of the same name, and any use of `$mockConsoleOutput`, as `hihaho.disallowed.consoleOutputMocking`.
- A test class that declares `$mockConsoleOutput = false` keeps `PendingCommand|int` for its own `$this->artisan()` calls.
- `LazilyRefreshDatabase` turns mocking off while it migrates, so `artisan()` in its `beforeRefreshingDatabase()` and `afterRefreshingDatabase()` hooks returns the exit code.
- A local stub that narrows `InteractsWithConsole::artisan()` becomes redundant; the two do not conflict.
