# Unlocked Livewire id properties

Flag a public id property on a Livewire component or form object that is not `#[Locked]`. The browser can set any unlocked public property, so a user who edits `postId` in the request payload points the next action at a record they cannot see.

| Rule                     | Targets                                                    | Identifier                           |
|--------------------------|------------------------------------------------------------|--------------------------------------|
| `UnlockedIdPropertyRule` | public `id`, `*Id`, `*Ids`, `*Uuid`, `*_id` … property without `#[Locked]` | `hihaho.livewire.unlockedIdProperty` |
| `UnlockedIdTraitPropertyRule` | the same, declared in a trait that a Livewire component uses | `hihaho.livewire.unlockedIdProperty` |

It checks nothing by default. Each project lists the namespaces to check:

```neon
parameters:
    unlockedLivewireIdProperty:
        namespaces:
            - App\Livewire
        excludeNamespaces: []
```

```php
final class EditPost extends Component
{
    public int $postId;             // reported

    #[Locked]
    public int $categoryId;         // fine

    public bool $showId = false;    // fine — a bool cannot point at a record
}
```

- Public, non-static properties are read, including those a constructor promotes and those a trait adds.
- Readonly properties are skipped: they cannot change once they are set.
- A trait property is reported in the trait file, once for each component that uses the trait, and the namespace check uses the component's namespace.
- An id the user picks on purpose (a select, a checkbox list) is fine when the server validates or scopes it. Mark it with an ignore that says how:
  ```php
  public ?int $authorId = null; // @phpstan-ignore hihaho.livewire.unlockedIdProperty (validated with exists, scoped to the user's team)
  ```
