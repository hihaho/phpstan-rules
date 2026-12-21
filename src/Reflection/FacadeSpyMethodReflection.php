<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Reflection;

use Override;
use PHPStan\Reflection\ClassMemberReflection;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptor;
use PHPStan\TrinaryLogic;
use PHPStan\Type\Type;

/**
 * A Mockery spy method called statically on a facade, declared by
 * {@see FacadeSpyMethodsClassReflectionExtension}: the facade's static method with the signature
 * of `MockInterface`'s instance method.
 */
final readonly class FacadeSpyMethodReflection implements MethodReflection
{
    public function __construct(
        private ClassReflection $facade,
        private MethodReflection $spyMethod,
    ) {}

    #[Override]
    public function getDeclaringClass(): ClassReflection
    {
        return $this->facade;
    }

    #[Override]
    public function isStatic(): bool
    {
        return true;
    }

    #[Override]
    public function isPrivate(): bool
    {
        return false;
    }

    #[Override]
    public function isPublic(): bool
    {
        return true;
    }

    #[Override]
    public function getDocComment(): ?string
    {
        return $this->spyMethod->getDocComment();
    }

    #[Override]
    public function getName(): string
    {
        return $this->spyMethod->getName();
    }

    #[Override]
    public function getPrototype(): ClassMemberReflection
    {
        return $this;
    }

    /**
     * @return list<ParametersAcceptor>
     */
    #[Override]
    public function getVariants(): array
    {
        return $this->spyMethod->getVariants();
    }

    #[Override]
    public function isDeprecated(): TrinaryLogic
    {
        return $this->spyMethod->isDeprecated();
    }

    #[Override]
    public function getDeprecatedDescription(): ?string
    {
        return $this->spyMethod->getDeprecatedDescription();
    }

    #[Override]
    public function isFinal(): TrinaryLogic
    {
        return TrinaryLogic::createNo();
    }

    #[Override]
    public function isInternal(): TrinaryLogic
    {
        return $this->spyMethod->isInternal();
    }

    #[Override]
    public function getThrowType(): ?Type
    {
        return $this->spyMethod->getThrowType();
    }

    #[Override]
    public function hasSideEffects(): TrinaryLogic
    {
        return TrinaryLogic::createYes();
    }
}
