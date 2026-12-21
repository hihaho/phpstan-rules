<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use Illuminate\Foundation\Testing\Concerns\InteractsWithConsole;
use Illuminate\Testing\PendingCommand;
use LogicException;
use Override;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Type\DynamicFunctionReturnTypeExtension;
use PHPStan\Type\DynamicMethodReturnTypeExtension;
use PHPStan\Type\IntegerType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use PHPUnit\Framework\TestCase;

/**
 * Laravel returns the exit code only once a test turns console mocking off, which
 * `presets/artisan-pending-command.neon` bans. A test class whose `$mockConsoleOutput` default is
 * not `true` keeps the declared type for its own `$this->artisan()` calls. Pest's `artisan()`
 * cannot see the test class, so it is always narrowed.
 *
 * Hooks `PHPUnit\Framework\TestCase`, so Orchestra Testbench's test case, which uses the trait
 * without extending Laravel's, is covered too.
 */
final readonly class ArtisanPendingCommandReturnTypeExtension implements DynamicFunctionReturnTypeExtension, DynamicMethodReturnTypeExtension
{
    private const string MOCK_CONSOLE_OUTPUT = 'mockConsoleOutput';

    #[Override]
    public function getClass(): string
    {
        return TestCase::class;
    }

    #[Override]
    public function isMethodSupported(MethodReflection $methodReflection): bool
    {
        return $methodReflection->getName() === 'artisan'
            && $methodReflection->getDeclaringClass()->hasTraitUse(InteractsWithConsole::class);
    }

    #[Override]
    public function isFunctionSupported(FunctionReflection $functionReflection): bool
    {
        return $functionReflection->getName() === 'Pest\Laravel\artisan';
    }

    #[Override]
    public function getTypeFromMethodCall(MethodReflection $methodReflection, MethodCall $methodCall, Scope $scope): ?Type
    {
        $testCases = $scope->getType($methodCall->var)->getObjectClassReflections();

        if ($testCases === [] || array_any($testCases, $this->mocksConsoleOutputOff(...))) {
            return null;
        }

        return $this->narrow(
            ParametersAcceptorSelector::selectFromArgs($scope, $methodCall->getArgs(), $methodReflection->getVariants())->getReturnType(),
        );
    }

    #[Override]
    public function getTypeFromFunctionCall(FunctionReflection $functionReflection, FuncCall $functionCall, Scope $scope): ?Type
    {
        return $this->narrow(
            ParametersAcceptorSelector::selectFromArgs($scope, $functionCall->getArgs(), $functionReflection->getVariants())->getReturnType(),
        );
    }

    /**
     * Returns null, keeping the declared type, when no PendingCommand is left: an override declared
     * `: int` narrows to never, which the PendingCommand check alone would accept.
     */
    private function narrow(Type $declaredType): ?Type
    {
        $narrowed = TypeCombinator::remove($declaredType, new IntegerType());

        if ($narrowed->getObjectClassNames() === [] || ! new ObjectType(PendingCommand::class)->isSuperTypeOf($narrowed)->yes()) {
            return null;
        }

        return $narrowed;
    }

    private function mocksConsoleOutputOff(ClassReflection $testCase): bool
    {
        $nativeTestCase = $testCase->getNativeReflection();

        if (! $nativeTestCase->hasProperty(self::MOCK_CONSOLE_OUTPUT)) {
            return true;
        }

        try {
            return $nativeTestCase->getProperty(self::MOCK_CONSOLE_OUTPUT)->getDefaultValue() !== true;
        } catch (LogicException) {
            // A default PHPStan cannot evaluate, such as an undefined constant.
            return true;
        }
    }
}
