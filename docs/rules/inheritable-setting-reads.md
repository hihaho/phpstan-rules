# Inheritable setting reads

Flag a direct read of a setting that stores `null` to mean "inherit from the parent". The read treats that `null` as the value, so the child ignores what it should inherit. Use the model's resolved getter instead.

| Rule                         | Targets                                         | Identifier                                  |
|------------------------------|-------------------------------------------------|---------------------------------------------|
| `InheritableSettingReadRule` | `$model->setting` read on a configured class    | `hihaho.conventions.inheritableSettingRead` |

It checks nothing by default. Each project lists its classes and their inheritable properties:

```neon
parameters:
    inheritableSettings:
        App\Models\Page:
            - layout
            - comments_enabled
```

```php
$page->layout;                  // reported
$page?->layout;                 // reported
isset($page->layout);           // reported — still reads the raw column
$page->resolvedLayout();        // fine
$page->layout = null;           // fine — writing null is how a setting goes back to inheriting
$section->layout;               // fine — not a configured class
```

- A read through a subclass counts.
- The getters that resolve the inheritance must read the raw column. Exempt them by path, or with an ignore that names the reason:
  ```neon
  parameters:
      ignoreErrors:
          -
              identifier: hihaho.conventions.inheritableSettingRead
              paths:
                  - app/Models/Concerns/InheritsPageSettings.php
  ```
- A configured class that does not exist aborts the analysis.
- Blade templates and query-builder column strings are not analysed.
