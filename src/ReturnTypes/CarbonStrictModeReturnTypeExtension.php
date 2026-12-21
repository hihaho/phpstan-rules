<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Override;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Type\DynamicStaticMethodReturnTypeExtension;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;

/**
 * Removes null from the return type of Carbon's create methods that return null only when strict
 * mode is off. Opt-in through presets/carbon-strict-mode.neon; extension.neon does not load it.
 *
 * rawCreateFromFormat() throws an InvalidFormatException in strict mode and returns null only
 * without it. create(), createFromFormat() and the ISO and locale variants return its result
 * (create() with a date string goes to parse(), which never returns null). createSafe() returns null
 * only on its own non-strict paths. Strict mode is on by default. createFromFormat() first calls
 * static::$createFromFormatFunction when a subclass sets one, so that has to stay unset too, and
 * these methods call rawCreateFromFormat() and isStrictModeEnabled() through static::, so a
 * subclass must not override those either. The preset states both conditions.
 *
 * make() is left out: it returns null for input it does not take as a date, such as an empty
 * string, in strict mode too.
 *
 * Only a call that runs Carbon's own implementation is narrowed. A method a subclass overrides, or
 * one PHPStan finds only on CarbonInterface, keeps its declared type. So does a call on an
 * expression, such as $class::create(): the class there is only a bound, and a subclass that
 * overrides the method may be the one that runs. Null is removed from the declared type rather than
 * replaced by the class name, so static::, self:: and parent:: calls inside a subclass stay static.
 *
 * It is an extension rather than a stub because PHPStan keeps the native `?static` return type
 * over a stub's `@return static`.
 */
final readonly class CarbonStrictModeReturnTypeExtension implements DynamicStaticMethodReturnTypeExtension
{
    private const array METHODS = [
        'create',
        'createSafe',
        'createFromFormat',
        'rawCreateFromFormat',
        'createFromIsoFormat',
        'createFromLocaleFormat',
        'createFromLocaleIsoFormat',
    ];

    private const array DECLARING_CLASSES = [
        Carbon::class,
        CarbonImmutable::class,
    ];

    #[Override]
    public function getClass(): string
    {
        return CarbonInterface::class;
    }

    #[Override]
    public function isStaticMethodSupported(MethodReflection $methodReflection): bool
    {
        return in_array($methodReflection->getName(), self::METHODS, strict: true)
            && in_array($methodReflection->getDeclaringClass()->getName(), self::DECLARING_CLASSES, strict: true);
    }

    #[Override]
    public function getTypeFromStaticMethodCall(MethodReflection $methodReflection, StaticCall $methodCall, Scope $scope): ?Type
    {
        if (! $methodCall->class instanceof Name) {
            return null;
        }

        $declaredType = ParametersAcceptorSelector::selectFromArgs(
            $scope,
            $methodCall->getArgs(),
            $methodReflection->getVariants(),
        )->getReturnType();

        return TypeCombinator::removeNull($declaredType);
    }
}
