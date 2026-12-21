<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ParameterClosureTypes\stubs;

use Illuminate\Database\Eloquent\Builder;

use function PHPStan\Testing\assertType;

final class RelationExistenceUnknownRelationTarget
{
    /**
     * @param Builder<Foo> $query
     */
    public function exercise(Builder $query): void
    {
        // Fail-safe: an unknown relation name is not narrowed — the default Builder<Model> stands,
        // so nothing is widened and real errors elsewhere are preserved.
        $query->whereHas('missing', function (Builder $q): void {
            assertType('Illuminate\Database\Eloquent\Builder<Illuminate\Database\Eloquent\Model>', $q);
        });
    }
}
