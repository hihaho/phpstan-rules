<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use Illuminate\Support\Stringable;
use Override;
use PhpParser\Node\Expr\FuncCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Type\DynamicFunctionReturnTypeExtension;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;

/**
 * Types Laravel's str($value) as Stringable, also when $value can be null. The framework declares
 * `($string is null ? object : Stringable)`, but str() checks func_num_args(): only a call without
 * arguments returns the anonymous forwarding class. PHPStan collapses `object|Stringable` to
 * `object`, so with the declared type a nullable argument loses the Stringable API.
 */
final readonly class StrHelperReturnTypeExtension implements DynamicFunctionReturnTypeExtension
{
    #[Override]
    public function isFunctionSupported(FunctionReflection $functionReflection): bool
    {
        return $functionReflection->getName() === 'str';
    }

    #[Override]
    public function getTypeFromFunctionCall(FunctionReflection $functionReflection, FuncCall $functionCall, Scope $scope): ?Type
    {
        $argument = $functionCall->getArgs()[0] ?? null;

        // An unpacked array can be empty, which makes it a call without arguments.
        if ($argument === null || $argument->unpack) {
            return null;
        }

        return new ObjectType(Stringable::class);
    }
}
