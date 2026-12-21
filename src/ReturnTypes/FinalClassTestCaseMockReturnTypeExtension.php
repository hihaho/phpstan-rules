<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use Override;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Type\DynamicMethodReturnTypeExtension;
use PHPStan\Type\DynamicStaticMethodReturnTypeExtension;
use PHPStan\Type\Type;
use PHPUnit\Framework\TestCase;

/**
 * Types a test case's double of a final class, from Laravel's `mock()`, `partialMock()` and
 * `spy()` or PHPUnit's `createStub()` family, as the class and the double's interface instead of
 * `never`. Loaded by the opt-in preset `presets/final-class-mocks.neon`.
 *
 * Hooks `PHPUnit\Framework\TestCase` for both instance and static calls: PHPUnit 12 declares
 * `createStub()` static, and Orchestra Testbench's test case uses Laravel's container trait
 * without extending Laravel's test case.
 */
final readonly class FinalClassTestCaseMockReturnTypeExtension implements DynamicMethodReturnTypeExtension, DynamicStaticMethodReturnTypeExtension
{
    public function __construct(
        private FinalClassMockTyper $typer,
    ) {}

    #[Override]
    public function getClass(): string
    {
        return TestCase::class;
    }

    #[Override]
    public function isMethodSupported(MethodReflection $methodReflection): bool
    {
        return $this->typer->testCaseDoubleInterface($methodReflection) !== null;
    }

    #[Override]
    public function isStaticMethodSupported(MethodReflection $methodReflection): bool
    {
        return $this->typer->testCaseDoubleInterface($methodReflection) !== null;
    }

    #[Override]
    public function getTypeFromMethodCall(MethodReflection $methodReflection, MethodCall $methodCall, Scope $scope): ?Type
    {
        return $this->type($methodReflection, $methodCall, $scope);
    }

    #[Override]
    public function getTypeFromStaticMethodCall(MethodReflection $methodReflection, StaticCall $methodCall, Scope $scope): ?Type
    {
        return $this->type($methodReflection, $methodCall, $scope);
    }

    private function type(MethodReflection $methodReflection, MethodCall|StaticCall $call, Scope $scope): ?Type
    {
        $doubleInterface = $this->typer->testCaseDoubleInterface($methodReflection);

        return $doubleInterface === null ? null : $this->typer->type($call->getArgs()[0] ?? null, $scope, $doubleInterface);
    }
}
