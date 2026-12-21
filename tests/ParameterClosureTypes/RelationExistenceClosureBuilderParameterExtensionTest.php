<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ParameterClosureTypes;

use Hihaho\PhpstanRules\Tests\RunsWithoutLaravelExtension;
use Override;

final class RelationExistenceClosureBuilderParameterExtensionTest extends RelationExistenceClosureBuilderParameterExtensionTestCase
{
    use RunsWithoutLaravelExtension;

    /**
     * Adds the unknown-relation fixture, whose fallback type only the package decides: larastan and
     * calebdw/phpstan-laravel type that closure with the parent model's builder themselves.
     *
     * @return iterable<mixed>
     */
    #[Override]
    public static function dataFileAsserts(): iterable
    {
        yield from parent::dataFileAsserts();
        yield from self::gatherAssertTypes(__DIR__ . '/stubs/RelationExistenceUnknownRelationTarget.php');
    }
}
