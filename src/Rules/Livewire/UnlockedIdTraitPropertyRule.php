<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Rules\Livewire;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InTraitNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;

/**
 * The trait half of UnlockedIdPropertyRule: a public id property that a trait
 * adds to a Livewire component is just as writable from the browser. PHPStan
 * reads a trait once per class that uses it, so the error lands in the trait
 * file and names the component.
 *
 * The namespace check uses the component's namespace, read from its class
 * name. An anonymous class has none there, so a trait it uses is not checked.
 *
 * @implements Rule<InTraitNode>
 * @see UnlockedIdTraitPropertyRuleTest
 */
final readonly class UnlockedIdTraitPropertyRule implements Rule
{
    private UnlockedIdProperties $properties;

    /**
     * @param  list<string>  $namespaces
     * @param  list<string>  $excludeNamespaces
     */
    public function __construct(array $namespaces, array $excludeNamespaces)
    {
        $this->properties = new UnlockedIdProperties($namespaces, $excludeNamespaces);
    }

    #[Override]
    public function getNodeType(): string
    {
        return InTraitNode::class;
    }

    /**
     * @param  InTraitNode  $node
     * @return list<IdentifierRuleError>
     */
    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $component = $node->getImplementingClassReflection();

        return $this->properties->errors($component->getNativeReflection()->getNamespaceName(), $component, $node->getOriginalNode());
    }
}
