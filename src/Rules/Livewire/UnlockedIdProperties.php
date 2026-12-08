<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Rules\Livewire;

use Hihaho\PhpstanRules\Traits\ChecksNamespace;
use PhpParser\Node\Identifier;
use PhpParser\Node\NullableType;
use PhpParser\Node\PropertyItem;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\Property;
use PhpParser\Node\Stmt\Trait_;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Finds the public id properties without `#[Locked]` that a class or trait
 * declares, for a Livewire component or form object in a checked namespace.
 *
 * @internal collaborator of UnlockedIdPropertyRule and UnlockedIdTraitPropertyRule; not part of the package's API.
 *
 * @see UnlockedIdPropertyRule
 * @see UnlockedIdTraitPropertyRule
 */
final readonly class UnlockedIdProperties
{
    use ChecksNamespace;

    /**
     * Strings, not ::class: livewire/livewire is not a dependency of this package.
     */
    private const array LIVEWIRE_CLASSES = [
        'Livewire\Component',
        'Livewire\Features\SupportFormObjects\Form',
    ];

    private const string LOCKED_ATTRIBUTE = 'Livewire\Attributes\Locked';

    private const string ID_NAME_PATTERN = '/(^(id|ids|uuid|uuids)|Id|Ids|Uuid|Uuids|_id|_ids|_uuid|_uuids)$/';

    /**
     * @param  list<string>  $namespaces
     * @param  list<string>  $excludeNamespaces
     */
    public function __construct(
        private array $namespaces,
        private array $excludeNamespaces,
    ) {}

    /**
     * @param  ?string  $namespace  the component's namespace: the class rule reads
     *                              it from the scope, which also knows it for an
     *                              anonymous class
     * @return list<IdentifierRuleError>
     */
    public function errors(?string $namespace, ClassReflection $component, ClassLike $declaration): array
    {
        if (! $this->isChecked($namespace, $component)) {
            return [];
        }

        $errors = [];

        foreach ($declaration->getProperties() as $property) {
            foreach ($this->unlockedIdItems($property) as $item) {
                if ($this->isDeclaredAgain($component, $declaration, $item)) {
                    continue;
                }

                $errors[] = RuleErrorBuilder::message("Public Livewire property {$component->getDisplayName()}::\${$item->name->toString()} holds an id but is not #[Locked], so the browser can change it.")
                    ->identifier('hihaho.livewire.unlockedIdProperty')
                    ->tip('Add #[Locked]. If the user picks this id on purpose and the server validates or scopes it, add @phpstan-ignore hihaho.livewire.unlockedIdProperty (reason).')
                    ->line($item->getStartLine())
                    ->build();
            }
        }

        return $errors;
    }

    private function isChecked(?string $namespace, ClassReflection $component): bool
    {
        return $this->namespaceMatchesAny($namespace, $this->namespaces)
            && ! $this->namespaceMatchesAny($namespace, $this->excludeNamespaces)
            && array_any($component->getAncestors(), static fn (ClassReflection $ancestor): bool => in_array($ancestor->getName(), self::LIVEWIRE_CLASSES, true));
    }

    /**
     * A class can declare a property of its trait again. Livewire then reads the
     * class's declaration, and UnlockedIdPropertyRule checks it there.
     */
    private function isDeclaredAgain(ClassReflection $component, ClassLike $declaration, PropertyItem $item): bool
    {
        $name = $item->name->toString();

        return $declaration instanceof Trait_
            && $component->hasNativeProperty($name)
            && $component->getNativeProperty($name)->getDeclaringTrait() === null;
    }

    /**
     * @return list<PropertyItem>
     */
    private function unlockedIdItems(Property $property): array
    {
        if (! $this->isClientWritable($property)) {
            return [];
        }

        return array_values(array_filter(
            $property->props,
            static fn (PropertyItem $item): bool => preg_match(self::ID_NAME_PATTERN, $item->name->toString()) === 1,
        ));
    }

    /**
     * A bool flag cannot point at a record, and static properties are not part
     * of the component state Livewire sends to the browser.
     */
    private function isClientWritable(Property $property): bool
    {
        return $property->isPublic()
            && ! $property->isStatic()
            && ! $this->isBool($property)
            && ! $this->isLocked($property);
    }

    private function isBool(Property $property): bool
    {
        $type = $property->type instanceof NullableType ? $property->type->type : $property->type;

        return $type instanceof Identifier && $type->toLowerString() === 'bool';
    }

    private function isLocked(Property $property): bool
    {
        foreach ($property->attrGroups as $group) {
            foreach ($group->attrs as $attribute) {
                if ($attribute->name->toString() === self::LOCKED_ATTRIBUTE) {
                    return true;
                }
            }
        }

        return false;
    }
}
