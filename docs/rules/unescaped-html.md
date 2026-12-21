# Unescaped values in raw-HTML sinks

Flag a value that can carry markup when it reaches code that prints HTML without escaping it. These render their content raw:

- spatie/laravel-html: `html()->a($href, $contents)`, `->span($contents)`, `->div($contents)`, `->html($html)` and `->children($children)`. Only attribute values and `->text()` are escaped.
- a Nova field marked `->asHtml()`

| Rule                                    | Targets                                                         | Identifier                           |
|-----------------------------------------|-----------------------------------------------------------------|--------------------------------------|
| `CombinedMethodCallRule` / `CombinedStaticCallRule` | content argument of a spatie builder, element or `Html::` facade call | `hihaho.html.unescapedBuilderContent` |
| `UnescapedHtmlFieldClosureRule` / `UnescapedHtmlFieldArrowFunctionRule` | return value of a `make()`, `displayUsing()` or `resolveUsing()` callback on an `->asHtml()` Nova field | `hihaho.html.unescapedHtmlField` |

It checks nothing by default. Each project lists the namespaces to check:

```neon
parameters:
    unescapedHtml:
        namespaces:
            - App
        excludeNamespaces: []
```

Concatenations, interpolations, ternaries, `??` and `sprintf()` are split, and each part is judged on its own. A part is safe when it is:

- a literal string, an int, a float, a bool, null or a backed enum
- passed through `e()`, `htmlspecialchars()` or `htmlentities()`
- an `Htmlable`, such as a builder chain ending in `->text()`, or that object's `->toHtml()`

Anything else is reported, including a plain `string` variable.

```php
Text::make('Title')->displayUsing(fn (?string $title) => html()->a($url, $title)->toHtml())->asHtml();    // reported — a() renders $title raw
Text::make('Title')->displayUsing(fn (?string $title) => html()->a($url)->text($title)->toHtml())->asHtml(); // fine

Text::make('Name')->displayUsing(fn (string $name) => "<b>{$name}</b>")->asHtml();          // reported
Text::make('Name')->displayUsing(fn (string $name) => '<b>' . e($name) . '</b>')->asHtml(); // fine
```

- Each `return` in a closure is judged on its own.
- Not checked: a `children()` call with a mapper (the mapper's own builder calls are), and a bare `->asHtml()` field with no callback.
- Mark trusted markup with an ignore that says why. [Swallowed exceptions](swallowed-exceptions.md#deliberate-swallows) shows how to make the reason mandatory.
  ```php
  $html->div($sanitised); // @phpstan-ignore hihaho.html.unescapedBuilderContent (purified on save)
  ```
