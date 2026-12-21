<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\Rules\Carbon;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Carbon\CarbonInterval;
use Carbon\CarbonPeriod;
use Hihaho\PhpstanRules\Rules\Carbon\CarbonStrictModeOffRule;
use Illuminate\Support\Carbon as IlluminateCarbon;
use Illuminate\Support\DateFactory;
use Illuminate\Support\Facades\Date;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<CarbonStrictModeOffRule>
 */
final class CarbonStrictModeOffRuleTest extends RuleTestCase
{
    #[Override]
    protected function getRule(): Rule
    {
        return new CarbonStrictModeOffRule();
    }

    #[Test]
    public function reports_a_use_strict_mode_call_that_can_turn_global_strict_mode_off(): void
    {
        $this->analyse([__DIR__ . '/stubs/StrictModeSwitches.php'], [
            [self::message(Carbon::class), 22],
            [self::message(CarbonImmutable::class), 23],
            [self::message(IlluminateCarbon::class), 24],
            [self::message(CarbonInterval::class), 25],
            [self::message(CarbonPeriod::class), 26],
            [self::message(Date::class), 27],
            [self::message(DateFactory::class), 28],
            [self::message(CarbonImmutable::class), 29],
            [self::message(Carbon::class), 30],
            [self::message(CarbonInterface::class), 31],
            [self::message(Carbon::class), 32],
            [self::message(Carbon::class), 33],
        ]);
    }

    private static function message(string $class): string
    {
        return "Call to {$class}::useStrictMode() can turn strict mode off: the carbon-strict-mode preset types Carbon's create methods as never null, which holds only in strict mode.";
    }
}
