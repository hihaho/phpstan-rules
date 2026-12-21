<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\Presets;

use App\Presets\FinalClassMocks\Invoicer;
use Mockery\MockInterface;
use Override;
use PhpParser\Node;
use PHPStan\Rules\Methods\CallMethodsRule;
use PHPStan\Rules\Methods\CallStaticMethodsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @extends RuleTestCase<DelegatingRule>
 */
abstract class FinalClassMocksPresetTestCase extends RuleTestCase
{
    /**
     * @return list<string>
     */
    abstract protected static function laravelExtensionConfigFiles(): array;

    #[Override]
    protected function getRule(): Rule
    {
        $container = self::getContainer();

        /** @var list<Rule<Node>> $rules */
        $rules = [
            $container->getByType(CallMethodsRule::class), // @phpstan-ignore phpstanApi.classConstant (the rule a consumer runs at level 8; a rename fails this test loudly)
            $container->getByType(CallStaticMethodsRule::class), // @phpstan-ignore phpstanApi.classConstant (the rule a consumer runs; a rename fails this test loudly)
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
            __DIR__ . '/../../presets/final-class-mocks.neon',
        ];
    }

    #[Test]
    public function checks_doubles_of_a_final_class_without_unresolvable_type_errors(): void
    {
        $this->analyse([__DIR__ . '/stubs/final-class-mocks.php'], [
            ['Call to an undefined method App\Presets\FinalClassMocks\Invoicer&' . MockInterface::class . '::shouldRecieve().', 30],
            ['Parameter #1 $invoiceId of method ' . Invoicer::class . '::send() expects int, string given.', 31],
            ['Method ' . TestCase::class . '::createPartialMock() invoked with 3 parameters, 2 required.', 32],
        ]);
    }
}
