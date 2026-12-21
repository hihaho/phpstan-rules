# Stubbed methods

`StubbedMethodsClassReflectionExtension` declares **instance** methods that exist at runtime but not in reflection, such as Faker providers added through `__call` and Laravel macros. It resolves nothing by default. Map `class => (method => return type)`:

```neon
parameters:
    stubbedMethods:
        Faker\Generator:
            videoTimeInMilliseconds: int
            validPassword: string
            timestampsOfVideoClicks: 'array<int, int>'
        Illuminate\Testing\TestResponse:
            assertSeeLivewire: Illuminate\Testing\TestResponse
            fillForm: Illuminate\Testing\TestResponse
        Laravel\Nova\Fields\Number:
            onlyOnExport: '$this'
```

- A configured method resolves to its return type, and a misspelled name still fails.
- Any PHPDoc type works. `$this`, `static` and `self` bind to the receiver, so a fluent macro keeps its chain typed.
- Arguments are not checked.
- Static calls (`__callStatic`) are not covered.
