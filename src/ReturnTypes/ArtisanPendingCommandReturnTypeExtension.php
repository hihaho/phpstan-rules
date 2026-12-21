<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use Illuminate\Foundation\Testing\Concerns\InteractsWithConsole;
use Override;
use PhpParser\Node\Expr\MethodCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Type\DynamicMethodReturnTypeExtension;
use PHPStan\Type\Type;
use PHPUnit\Framework\TestCase;

/**
 * Types a test's `$this->artisan()` as the `PendingCommand` it returns while console output is
 * mocked, instead of Laravel's declared `PendingCommand|int`.
 *
 * Laravel returns the exit code only once a test turns console mocking off. The opt-in preset
 * `presets/artisan-pending-command.neon` loads this extension and bans the runtime switches:
 * `withoutMockingConsoleOutput()`, Pest's helper of that name and `$mockConsoleOutput`. A test
 * class that declares `$mockConsoleOutput` with any default other than `true` keeps the declared type.
 *
 * Hooks `PHPUnit\Framework\TestCase`, so Orchestra Testbench's test case, which uses the trait
 * without extending Laravel's, is covered too.
 */
final readonly class ArtisanPendingCommandReturnTypeExtension implements DynamicMethodReturnTypeExtension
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
    public function getTypeFromMethodCall(MethodReflection $methodReflection, MethodCall $methodCall, Scope $scope): ?Type
    {
        $testCases = $scope->getType($methodCall->var)->getObjectClassReflections();

        if ($testCases === [] || array_any($testCases, $this->mocksConsoleOutputOff(...))) {
            return null;
        }

        return ArtisanPendingCommandTyper::narrow(
            ParametersAcceptorSelector::selectFromArgs($scope, $methodCall->getArgs(), $methodReflection->getVariants())->getReturnType(),
        );
    }

    private function mocksConsoleOutputOff(ClassReflection $testCase): bool
    {
        $nativeTestCase = $testCase->getNativeReflection();

        if (! $nativeTestCase->hasProperty(self::MOCK_CONSOLE_OUTPUT)) {
            return true;
        }

        return $nativeTestCase->getProperty(self::MOCK_CONSOLE_OUTPUT)->getDefaultValue() !== true;
    }
}
