<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\Presets;

use Hihaho\PhpstanRules\Rules\Testing\FacadeSpyOutsideTestsRule;
use Illuminate\Support\Facades\Log;
use Mockery\VerificationDirector;
use Override;
use PhpParser\Node;
use PHPStan\Rules\Methods\CallMethodsRule;
use PHPStan\Rules\Methods\CallStaticMethodsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * The facade-spy preset as a consumer includes it, checked through PHPStan's own method-call
 * rules: spy assertions on a facade pass in a test, a misspelled spy method or expectation is
 * still reported, and a spy method outside the test paths is reported by the preset's rule.
 *
 * @extends RuleTestCase<DelegatingRule>
 */
abstract class FacadeSpyPresetTestCase extends RuleTestCase
{
    private const string OUTSIDE_TESTS = 'outside the test paths: a facade has it only after a test spies the facade';

    /**
     * The config files of the Laravel extension the test runs under, from a `Runs…` trait.
     *
     * @return list<string>
     */
    abstract protected static function laravelExtensionConfigFiles(): array;

    #[Override]
    protected function getRule(): Rule
    {
        $container = self::getContainer();

        /** @var list<Rule<Node>> $rules */
        $rules = [
            $container->getByType(CallStaticMethodsRule::class), // @phpstan-ignore phpstanApi.classConstant (the rule a consumer runs; a rename fails this test loudly)
            $container->getByType(CallMethodsRule::class), // @phpstan-ignore phpstanApi.classConstant (the rule a consumer runs at level 8; a rename fails this test loudly)
            $container->getByType(FacadeSpyOutsideTestsRule::class),
        ];

        return new DelegatingRule($rules);
    }

    /**
     * @return list<string>
     */
    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [
            ...static::laravelExtensionConfigFiles(),
            __DIR__ . '/facade-spy.neon',
        ];
    }

    #[Test]
    public function types_spy_assertions_on_a_facade_in_a_test(): void
    {
        $this->analyse([__DIR__ . '/stubs/facade-spy/tests/LogSpyAssertions.php'], [
            ['Call to an undefined static method ' . Log::class . '::shouldHaveRecieved().', 21],
            ['Call to an undefined method ' . VerificationDirector::class . '::onse().', 22],
        ]);
    }

    #[Test]
    public function reports_a_spy_method_outside_the_test_paths(): void
    {
        $this->analyse([__DIR__ . '/stubs/facade-spy/app/LogSpyInApp.php'], [
            ['Call to Mockery spy method ' . Log::class . '::shouldHaveReceived() ' . self::OUTSIDE_TESTS . '.', 11],
        ]);
    }
}
