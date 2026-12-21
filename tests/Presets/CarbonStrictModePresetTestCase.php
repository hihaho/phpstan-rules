<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\Presets;

use Carbon\CarbonImmutable;
use Hihaho\PhpstanRules\Rules\Carbon\CarbonStrictModeOffRule;
use Illuminate\Support\Facades\Date;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<CarbonStrictModeOffRule>
 */
abstract class CarbonStrictModePresetTestCase extends RuleTestCase
{
    private const string STRICT_MODE_OFF = "can turn strict mode off: the carbon-strict-mode preset types Carbon's create methods as never null, which holds only in strict mode";

    /**
     * @return list<string>
     */
    abstract protected static function laravelExtensionConfigFiles(): array;

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(CarbonStrictModeOffRule::class);
    }

    /**
     * @return list<string>
     */
    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [
            ...static::laravelExtensionConfigFiles(),
            __DIR__ . '/carbon-strict-mode.neon',
        ];
    }

    #[Test]
    public function reports_turning_strict_mode_off(): void
    {
        $this->analyse([__DIR__ . '/stubs/carbon-strict-mode-off.php'], [
            ['Call to ' . CarbonImmutable::class . '::useStrictMode() ' . self::STRICT_MODE_OFF . '.', 12],
            ['Call to ' . Date::class . '::useStrictMode() ' . self::STRICT_MODE_OFF . '.', 13],
        ]);
    }
}
