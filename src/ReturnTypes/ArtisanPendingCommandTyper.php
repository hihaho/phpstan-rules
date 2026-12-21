<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\ReturnTypes;

use Illuminate\Testing\PendingCommand;
use PHPStan\Type\IntegerType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;

/**
 * Narrows a declared `PendingCommand|int` to `PendingCommand`, for the artisan() return-type
 * extensions. Anything that does not narrow to a PendingCommand, such as an override declared to
 * return an int, keeps its declared type.
 *
 * @internal
 */
final class ArtisanPendingCommandTyper
{
    public static function narrow(Type $declaredType): ?Type
    {
        $narrowed = TypeCombinator::remove($declaredType, new IntegerType());

        if ($narrowed->getObjectClassNames() === [] || ! new ObjectType(PendingCommand::class)->isSuperTypeOf($narrowed)->yes()) {
            return null;
        }

        return $narrowed;
    }
}
