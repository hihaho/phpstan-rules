# Trait requires interface

Flag a class or enum that uses a configured trait without implementing the interface that trait belongs with. PHP cannot make a trait require an interface, so nothing breaks at runtime, but every tool that finds such classes **by interface** skips it.

| Rule                          | Targets                                              | Identifier                                 |
|-------------------------------|------------------------------------------------------|--------------------------------------------|
| `TraitRequiresInterfaceRule`  | class/enum using trait `T` without implementing `I`  | `hihaho.conventions.traitRequiresInterface`|

It checks nothing by default. Each project maps `trait => interface`:

```neon
parameters:
    traitRequiresInterface:
        App\Enums\Concerns\HasLocalization: App\Enums\Contracts\LocalizedEnumContract
        App\Enums\Concerns\SideMenu: App\Enums\Contracts\SideMenuContract
```

```php
enum PortalPdfState: string          // reported — has localizationKey(), invisible to the contract
{
    use HasLocalization;
}

enum ActionType: int implements BaseActionType   // fine — BaseActionType extends the contract
{
    use HasLocalization;
}
```

- Interfaces and traits reached through a parent class, another interface or another trait count.
- Traits and interfaces themselves are never flagged.
- A configured name that does not exist, or is the wrong kind, aborts the analysis with an `InvalidArgumentException`, so a typo cannot silently disable the rule.
