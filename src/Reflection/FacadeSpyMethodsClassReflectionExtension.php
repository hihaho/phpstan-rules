<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Reflection;

use Hihaho\PhpstanRules\Rules\Testing\FacadeSpyOutsideTestsRule;
use Illuminate\Support\Facades\Facade;
use Mockery\MockInterface;
use Override;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\MethodsClassReflectionExtension;
use PHPStan\Reflection\ReflectionProvider;

/**
 * Declares Mockery's `shouldHaveReceived()` and `shouldNotHaveReceived()` as static methods of
 * every facade, so a test can assert on a spied facade (`Log::shouldHaveReceived('info')`) without
 * `staticMethod.notFound`.
 *
 * `Facade::spy()` swaps the facade's root for a Mockery spy and forwards the static call to it, so
 * each method takes the signature and return type `MockInterface` declares, a stub from
 * phpstan/phpstan-mockery included. The opt-in preset `presets/facade-spy.neon` loads this
 * extension with {@see FacadeSpyOutsideTestsRule}, which reports the methods outside tests.
 */
final readonly class FacadeSpyMethodsClassReflectionExtension implements MethodsClassReflectionExtension
{
    /**
     * Lower-cased, as PHP matches method names case-insensitively.
     */
    public const array METHODS = ['shouldhavereceived', 'shouldnothavereceived'];

    public function __construct(
        private ReflectionProvider $reflectionProvider,
    ) {}

    #[Override]
    public function hasMethod(ClassReflection $classReflection, string $methodName): bool
    {
        return in_array(strtolower($methodName), self::METHODS, true)
            && $classReflection->is(Facade::class)
            && $this->reflectionProvider->hasClass(MockInterface::class);
    }

    #[Override]
    public function getMethod(ClassReflection $classReflection, string $methodName): MethodReflection
    {
        return new FacadeSpyMethodReflection(
            $classReflection,
            $this->reflectionProvider->getClass(MockInterface::class)->getNativeMethod($methodName),
        );
    }
}
