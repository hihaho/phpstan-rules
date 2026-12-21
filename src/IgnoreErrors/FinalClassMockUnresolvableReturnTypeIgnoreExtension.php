<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\IgnoreErrors;

use Hihaho\PhpstanRules\ReturnTypes\FinalClassMockTyper;
use Hihaho\PhpstanRules\ReturnTypes\FinalClassTestCaseMockReturnTypeExtension;
use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Error;
use PHPStan\Analyser\IgnoreErrorExtension;
use PHPStan\Analyser\Scope;
use PHPUnit\Framework\TestCase;

/**
 * Drops the "contains unresolvable type" error on a test case's double of a final class.
 * PHPStan checks the return type the method declares, `never` for a final class, not the type
 * {@see FinalClassTestCaseMockReturnTypeExtension} gives the
 * call, so the error stays after the call is typed. Loaded by the opt-in preset
 * `presets/final-class-mocks.neon`.
 */
final readonly class FinalClassMockUnresolvableReturnTypeIgnoreExtension implements IgnoreErrorExtension
{
    private const array IDENTIFIERS = ['method.unresolvableReturnType', 'staticMethod.unresolvableReturnType'];

    public function __construct(
        private FinalClassMockTyper $typer,
    ) {}

    #[Override]
    public function shouldIgnore(Error $error, Node $node, Scope $scope): bool
    {
        if (! in_array($error->getIdentifier(), self::IDENTIFIERS, true)
            || ! $node instanceof MethodCall && ! $node instanceof StaticCall
            || ! $node->name instanceof Identifier
            || $node->isFirstClassCallable()) {
            return false;
        }

        $calledOn = match (true) {
            $node instanceof MethodCall => $scope->getType($node->var),
            $node->class instanceof Name => $scope->resolveTypeByName($node->class),
            default => $scope->getType($node->class)->getObjectTypeOrClassStringObjectType(),
        };

        $methodReflection = $scope->getMethodReflection($calledOn, $node->name->toString());

        if ($methodReflection === null || ! $methodReflection->getDeclaringClass()->is(TestCase::class)) {
            return false;
        }

        $doubleInterface = $this->typer->testCaseDoubleInterface($methodReflection);

        return $doubleInterface !== null && $this->typer->type($node->getArgs()[0] ?? null, $scope, $doubleInterface) !== null;
    }
}
