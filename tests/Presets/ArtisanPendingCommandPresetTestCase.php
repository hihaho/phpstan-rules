<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\Presets;

use App\Presets\ConsoleMockingTest;
use Illuminate\Foundation\Testing\Concerns\InteractsWithConsole;
use Illuminate\Foundation\Testing\TestCase;
use Override;
use PhpParser\Node;
use PHPStan\Rules\Methods\CallMethodsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;
use Spaze\PHPStan\Rules\Disallowed\Calls\FunctionCalls;
use Spaze\PHPStan\Rules\Disallowed\Calls\MethodCalls;
use Spaze\PHPStan\Rules\Disallowed\Calls\StaticCalls;
use Spaze\PHPStan\Rules\Disallowed\Usages\InstancePropertyUsages;

/**
 * @extends RuleTestCase<DelegatingRule>
 */
abstract class ArtisanPendingCommandPresetTestCase extends RuleTestCase
{
    private const string MESSAGE = 'artisan() would then return an int, not the PendingCommand the artisan-pending-command preset types it as';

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
            $container->getByType(MethodCalls::class),
            $container->getByType(StaticCalls::class),
            $container->getByType(FunctionCalls::class),
            $container->getByType(InstancePropertyUsages::class),
            $container->getByType(CallMethodsRule::class), // @phpstan-ignore phpstanApi.classConstant (the rule a consumer runs at level 8; a rename fails this test loudly)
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
            __DIR__ . '/artisan-pending-command.neon',
        ];
    }

    #[Test]
    public function bans_switching_console_mocking_off_and_types_artisan_as_a_pending_command(): void
    {
        $this->analyse([__DIR__ . '/stubs/artisan-console-mocking.php'], [
            ['Calling ' . InteractsWithConsole::class . '::withoutMockingConsoleOutput() (as ' . ConsoleMockingTest::class . '::withoutMockingConsoleOutput()) is forbidden, ' . self::MESSAGE . '.', 13],
            ['Using ' . InteractsWithConsole::class . '::$mockConsoleOutput (as ' . ConsoleMockingTest::class . '::$mockConsoleOutput) is forbidden, ' . self::MESSAGE . '.', 14],
            ['Calling Pest\Laravel\withoutMockingConsoleOutput() (as withoutMockingConsoleOutput()) is forbidden, ' . self::MESSAGE . '.', 15],
            ['Calling ' . InteractsWithConsole::class . '::withoutMockingConsoleOutput() (as ' . TestCase::class . '::withoutMockingConsoleOutput()) is forbidden, ' . self::MESSAGE . '.', 16],
        ]);
    }
}
