<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes;

use Hihaho\PhpstanRules\Tests\RunsUnderLarastan;
use Override;

final class StrHelperReturnTypeExtensionLarastanTest extends StrHelperReturnTypeExtensionTestCase
{
    use RunsUnderLarastan;

    /**
     * Leaves out StrHelperDeclaredTypeTarget: larastan replaces the declared type of those calls.
     *
     * @return iterable<mixed>
     */
    #[Override]
    public static function dataFileAsserts(): iterable
    {
        yield from self::gatherAssertTypes(__DIR__ . '/stubs/StrHelperTarget.php');
    }
}
