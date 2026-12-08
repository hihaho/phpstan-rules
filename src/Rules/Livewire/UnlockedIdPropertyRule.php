<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Rules\Livewire;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;

/**
 * The browser can set any public property of a Livewire component or form
 * object that is not `#[Locked]`. A public id property is how a user points a
 * component at a record they cannot see: change the id in the request payload
 * and the next action runs against it.
 *
 * An id the user picks on purpose (a select, a checkbox list) is fine when the
 * server validates or scopes it; mark those with an ignore that says how.
 *
 * Reads the class's own declarations; UnlockedIdTraitPropertyRule reads the
 * properties a trait adds.
 *
 * Inert until a project lists the namespaces to check.
 *
 * @implements Rule<InClassNode>
 * @see UnlockedIdPropertyRuleTest
 */
final readonly class UnlockedIdPropertyRule implements Rule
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
        return InClassNode::class;
    }

    /**
     * @param  InClassNode  $node
     * @return list<IdentifierRuleError>
     */
    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        return $this->properties->errors($scope->getNamespace(), $node->getClassReflection(), $node->getOriginalNode());
    }
}
