<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\Presets;

use Override;
use PHPStan\Rules\Methods\CallMethodsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<CallMethodsRule>
 */
abstract class CarbonWithoutPresetTestCase extends RuleTestCase
{
    /**
     * @return list<string>
     */
    abstract protected static function laravelExtensionConfigFiles(): array;

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(CallMethodsRule::class); // @phpstan-ignore phpstanApi.classConstant (the rule a consumer runs at level 8; a rename fails this test loudly)
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [
            ...static::laravelExtensionConfigFiles(),
            __DIR__ . '/carbon-without-preset.neon',
        ];
    }

    #[Test]
    public function extension_neon_alone_leaves_every_call_nullable(): void
    {
        $this->analyse([__DIR__ . '/stubs/carbon-strict-mode.php'], [
            ['Cannot call method isPast() on Carbon\CarbonImmutable|null.', 16],
            ['Cannot call method isPast() on Carbon\Carbon|null.', 17],
            ['Cannot call method isPast() on Illuminate\Support\Carbon|null.', 18],
            ['Cannot call method isPast() on Carbon\CarbonImmutable|null.', 19],
            ['Cannot call method isPast() on Carbon\CarbonImmutable|null.', 20],
        ]);
    }
}
