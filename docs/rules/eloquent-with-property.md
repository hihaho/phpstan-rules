# Eloquent `$with` property

Flag a non-empty `$with` property on an Eloquent `Model`. It eager-loads its relations on **every** query for that model, whether the caller needs them or not. Load relations at the call site instead.

| Rule                          | Targets                                   | Identifier                                 |
|-------------------------------|-------------------------------------------|--------------------------------------------|
| `NoEloquentWithPropertyRule`  | `protected $with = [...]` on a `Model`    | `hihaho.conventions.noEloquentWithProperty`|

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Interaction extends Model
{
    protected $with = ['chapters'];  // reported — eager-loads on every query
    protected $with = [];            // fine — explicit empty default is a no-op
}

// Load where actually needed:
Interaction::query()->with('chapters')->get();
$interaction->loadMissing('chapters');
```
