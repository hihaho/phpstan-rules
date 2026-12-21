<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use DG\BypassFinals;
use Illuminate\Foundation\Testing\Concerns\InteractsWithContainer;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use PhpParser\Node\Arg;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\IntersectionType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Stub;

/**
 * Types a test double of a final class as the class and its mock interface, for the
 * final-class-mocks preset. PHPStan reduces `FinalClass&MockInterface` to `never`, because a final
 * class cannot implement an interface it does not declare; dg/bypass-finals removes the `final`
 * keyword at runtime, so the double does both.
 *
 * Nothing is narrowed unless dg/bypass-finals is installed and every class the first argument
 * names is a final class written in PHP.
 *
 * @internal
 */
final readonly class FinalClassMockTyper
{
    private const array LARAVEL_METHODS = ['mock', 'partialmock', 'spy'];

    private const array PHPUNIT_METHODS = [
        'createstub' => Stub::class,
        'createconfiguredstub' => Stub::class,
        'createmock' => MockObject::class,
        'createconfiguredmock' => MockObject::class,
        'createpartialmock' => MockObject::class,
    ];

    private const array DOUBLE_INTERFACES = [MockInterface::class, LegacyMockInterface::class, MockObject::class, Stub::class];

    public function __construct(
        private ReflectionProvider $reflectionProvider,
        private string $bypassFinalsClass = BypassFinals::class,
    ) {}

    public function testCaseDoubleInterface(MethodReflection $methodReflection): ?string
    {
        $name = strtolower($methodReflection->getName());

        if (in_array($name, self::LARAVEL_METHODS, true)) {
            return $methodReflection->getDeclaringClass()->hasTraitUse(InteractsWithContainer::class)
                ? MockInterface::class
                : null;
        }

        return self::PHPUNIT_METHODS[$name] ?? null;
    }

    /**
     * The type of a double of the final class or classes the first argument names, or null to keep
     * the declared type.
     */
    public function type(?Arg $firstArg, Scope $scope, string $doubleInterface): ?Type
    {
        if (! $firstArg instanceof Arg || ! $this->bypassFinalsInstalled()) {
            return null;
        }

        $classNames = $scope->getType($firstArg->value)->getConstantStrings();

        if ($classNames === []) {
            return null;
        }

        $types = [];

        foreach ($classNames as $className) {
            $finalClass = $this->finalClass($className->getValue());

            if (! $finalClass instanceof ClassReflection) {
                return null;
            }

            $types[] = new IntersectionType([new ObjectType($finalClass->getName()), new ObjectType($doubleInterface)]);
        }

        return TypeCombinator::union(...$types);
    }

    /**
     * The intersection a PHPDoc type such as `FinalService&MockInterface` describes, or null when it
     * is not one final class with interfaces, at least one of them a double's.
     *
     * @param  list<Type>  $types
     */
    public function intersect(array $types): ?Type
    {
        if (! $this->bypassFinalsInstalled()) {
            return null;
        }

        $kinds = array_map($this->kindOf(...), $types);
        $counts = array_count_values(array_filter($kinds, is_string(...)));

        return ! in_array(null, $kinds, true) && ($counts['final'] ?? 0) === 1 && ($counts['double'] ?? 0) > 0
            ? new IntersectionType($types)
            : null;
    }

    private function kindOf(Type $type): ?string
    {
        $classNames = $type->getObjectClassNames();

        if (count($classNames) !== 1 || ! $this->reflectionProvider->hasClass($classNames[0])) {
            return null;
        }

        return match (true) {
            $this->isDoubleInterface($classNames[0]) => 'double',
            $this->finalClass($classNames[0]) instanceof ClassReflection => 'final',
            $this->reflectionProvider->getClass($classNames[0])->isInterface() => 'interface',
            default => null,
        };
    }

    private function bypassFinalsInstalled(): bool
    {
        return $this->reflectionProvider->hasClass($this->bypassFinalsClass);
    }

    public function isDoubleInterface(string $className): bool
    {
        return in_array($className, self::DOUBLE_INTERFACES, true);
    }

    /**
     * A built-in final class stays final: dg/bypass-finals rewrites only PHP source files.
     */
    private function finalClass(string $className): ?ClassReflection
    {
        if (! $this->reflectionProvider->hasClass($className)) {
            return null;
        }

        $classReflection = $this->reflectionProvider->getClass($className);

        return $classReflection->isFinalByKeyword() && ! $classReflection->isEnum() && ! $classReflection->isBuiltin()
            ? $classReflection
            : null;
    }
}
