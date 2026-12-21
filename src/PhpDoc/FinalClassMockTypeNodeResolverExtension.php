<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\PhpDoc;

use Hihaho\PhpstanRules\ReturnTypes\FinalClassMockTyper;
use Override;
use PHPStan\Analyser\NameScope;
use PHPStan\PhpDoc\TypeNodeResolver;
use PHPStan\PhpDoc\TypeNodeResolverAwareExtension;
use PHPStan\PhpDoc\TypeNodeResolverExtension;
use PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode;
use PHPStan\PhpDocParser\Ast\Type\IntersectionTypeNode;
use PHPStan\PhpDocParser\Ast\Type\TypeNode;
use PHPStan\Type\Type;

/**
 * Loaded by the opt-in preset `presets/final-class-mocks.neon`.
 */
final class FinalClassMockTypeNodeResolverExtension implements TypeNodeResolverAwareExtension, TypeNodeResolverExtension
{
    private TypeNodeResolver $typeNodeResolver;

    public function __construct(
        private readonly FinalClassMockTyper $typer,
    ) {}

    #[Override]
    public function setTypeNodeResolver(TypeNodeResolver $typeNodeResolver): void
    {
        $this->typeNodeResolver = $typeNodeResolver;
    }

    #[Override]
    public function resolve(TypeNode $typeNode, NameScope $nameScope): ?Type
    {
        if (! $typeNode instanceof IntersectionTypeNode || ! $this->namesDoubleInterface($typeNode, $nameScope)) {
            return null;
        }

        return $this->typer->intersect($this->typeNodeResolver->resolveMultiple($typeNode->types, $nameScope));
    }

    /**
     * Checked before the members are resolved, as PHPStan resolves them again whenever this returns null.
     */
    private function namesDoubleInterface(IntersectionTypeNode $typeNode, NameScope $nameScope): bool
    {
        return array_any(
            $typeNode->types,
            fn (TypeNode $member): bool => $member instanceof IdentifierTypeNode && $this->typer->isDoubleInterface($nameScope->resolveStringName($member->name)),
        );
    }
}
