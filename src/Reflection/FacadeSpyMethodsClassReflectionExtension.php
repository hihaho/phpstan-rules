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
 * `Facade::spy()` swaps the facade's root for a Mockery spy and `__callStatic()` forwards to it, so
 * each method takes `MockInterface`'s signature. Laravel 13.50 and later declare the methods on
 * `Facade`, and that declaration wins. Load it only with {@see FacadeSpyOutsideTestsRule},
 * as `presets/facade-spy.neon` does.
 */
final readonly class FacadeSpyMethodsClassReflectionExtension implements MethodsClassReflectionExtension
{
    public const array LOWER_CASED_METHODS = ['shouldhavereceived', 'shouldnothavereceived'];

    public function __construct(
        private ReflectionProvider $reflectionProvider,
    ) {}

    #[Override]
    public function hasMethod(ClassReflection $classReflection, string $methodName): bool
    {
        return in_array(strtolower($methodName), self::LOWER_CASED_METHODS, true)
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
