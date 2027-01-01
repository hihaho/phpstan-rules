<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use Hihaho\PhpstanRules\Reflection\FacadeSpyMethodsClassReflectionExtension;
use Illuminate\Support\Facades\Facade;
use Mockery\MockInterface;
use Override;
use PhpParser\Node\Expr\StaticCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\DynamicStaticMethodReturnTypeExtension;
use PHPStan\Type\Type;

/**
 * Laravel 13.50.0 declares the spy methods on `Facade` with a union return type, on which
 * `->once()` is undefined (fixed by laravel/framework#63270). With Mockery, the call returns what
 * the spy's own method returns.
 *
 * It is an extension rather than a stub because Larastan and phpstan-laravel already stub `Facade`,
 * and PHPStan does not merge two stubs of one class.
 */
final readonly class FacadeSpyReturnTypeExtension implements DynamicStaticMethodReturnTypeExtension
{
    public function __construct(
        private ReflectionProvider $reflectionProvider,
    ) {}

    #[Override]
    public function getClass(): string
    {
        return Facade::class;
    }

    #[Override]
    public function isStaticMethodSupported(MethodReflection $methodReflection): bool
    {
        return in_array(strtolower($methodReflection->getName()), FacadeSpyMethodsClassReflectionExtension::LOWER_CASED_METHODS, true)
            && $methodReflection->getDeclaringClass()->getName() === Facade::class
            && $this->reflectionProvider->hasClass(MockInterface::class);
    }

    #[Override]
    public function getTypeFromStaticMethodCall(MethodReflection $methodReflection, StaticCall $methodCall, Scope $scope): Type
    {
        $spyMethod = $this->reflectionProvider->getClass(MockInterface::class)->getNativeMethod($methodReflection->getName());

        return ParametersAcceptorSelector::selectFromArgs(
            $scope,
            $methodCall->getArgs(),
            $spyMethod->getVariants(),
        )->getReturnType();
    }
}
