<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use Override;
use PhpParser\Node\Expr\FuncCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Type\DynamicFunctionReturnTypeExtension;
use PHPStan\Type\Type;

/**
 * Types Pest's `artisan()` helper like {@see ArtisanPendingCommandReturnTypeExtension} types
 * `$this->artisan()`: it forwards to the test case's method.
 */
final readonly class PestArtisanPendingCommandReturnTypeExtension implements DynamicFunctionReturnTypeExtension
{
    #[Override]
    public function isFunctionSupported(FunctionReflection $functionReflection): bool
    {
        return $functionReflection->getName() === 'Pest\Laravel\artisan';
    }

    #[Override]
    public function getTypeFromFunctionCall(FunctionReflection $functionReflection, FuncCall $functionCall, Scope $scope): ?Type
    {
        return ArtisanPendingCommandTyper::narrow(
            ParametersAcceptorSelector::selectFromArgs($scope, $functionCall->getArgs(), $functionReflection->getVariants())->getReturnType(),
        );
    }
}
