<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ParameterClosureTypes;

use Override;
use PHPStan\Testing\TypeInferenceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * larastan 3.12+ and calebdw/phpstan-laravel type these closures too, so only the run without a
 * Laravel extension shows the package's own typing. The other two check that the package and the
 * Laravel extension together still give the related model's builder.
 */
abstract class RelationExistenceClosureBuilderParameterExtensionTestCase extends TypeInferenceTestCase
{
    /**
     * The config files of the Laravel extension the test runs under, from a `Runs…` trait.
     *
     * @return list<string>
     */
    abstract protected static function laravelExtensionConfigFiles(): array;

    /**
     * @return iterable<mixed>
     */
    public static function dataFileAsserts(): iterable
    {
        yield from self::gatherAssertTypes(__DIR__ . '/stubs/RelationExistenceClosureTarget.php');
        yield from self::gatherAssertTypes(__DIR__ . '/stubs/RelationExistenceAliasTarget.php');
    }

    #[DataProvider('dataFileAsserts')]
    public function testFileAsserts(string $assertType, string $file, mixed ...$args): void
    {
        $this->assertFileAsserts($assertType, $file, ...$args);
    }

    /**
     * @return list<string>
     */
    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [
            ...static::laravelExtensionConfigFiles(),
            __DIR__ . '/config.neon',
        ];
    }
}
