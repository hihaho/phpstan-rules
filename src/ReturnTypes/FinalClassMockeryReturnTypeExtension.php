<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use Mockery;
use Mockery\MockInterface;
use Override;
use PhpParser\Node\Expr\StaticCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Type\DynamicStaticMethodReturnTypeExtension;
use PHPStan\Type\Type;

/**
 * Types `Mockery::mock()` and `Mockery::spy()` of a final class as the class and `MockInterface`
 * instead of the `never` phpstan/phpstan-mockery makes of it. Only the first argument is read.
 * Loaded by the opt-in preset `presets/final-class-mocks.neon`.
 */
final readonly class FinalClassMockeryReturnTypeExtension implements DynamicStaticMethodReturnTypeExtension
{
    public function __construct(
        private FinalClassMockTyper $typer,
    ) {}

    #[Override]
    public function getClass(): string
    {
        return Mockery::class;
    }

    #[Override]
    public function isStaticMethodSupported(MethodReflection $methodReflection): bool
    {
        return in_array($methodReflection->getName(), ['mock', 'spy'], true);
    }

    #[Override]
    public function getTypeFromStaticMethodCall(MethodReflection $methodReflection, StaticCall $methodCall, Scope $scope): ?Type
    {
        return $this->typer->type($methodCall->getArgs()[0] ?? null, $scope, MockInterface::class);
    }
}
