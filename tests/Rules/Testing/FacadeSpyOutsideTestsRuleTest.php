<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\Rules\Testing;

use Hihaho\PhpstanRules\Rules\Testing\FacadeSpyOutsideTestsRule;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<FacadeSpyOutsideTestsRule>
 */
final class FacadeSpyOutsideTestsRuleTest extends RuleTestCase
{
    private const string OUTSIDE_TESTS = 'outside the test paths: a facade has it only after a test spies the facade';

    private const string APP_FILE = __DIR__ . '/stubs/app/FacadeSpyInApp.php';

    private const string TEST_FILE = __DIR__ . '/stubs/tests/SpiedFacadeAssertions.php';

    /**
     * @var list<string>
     */
    private array $testPaths = [];

    private string $workingDirectory = __DIR__;

    private ?string $copiedAppFile = null;

    #[Override]
    protected function getRule(): Rule
    {
        return new FacadeSpyOutsideTestsRule($this->testPaths, $this->workingDirectory);
    }

    protected function tearDown(): void
    {
        if ($this->copiedAppFile !== null) {
            unlink($this->copiedAppFile);
            rmdir(dirname($this->copiedAppFile));
        }
        parent::tearDown();
    }

    #[Test]
    public function reports_facade_spy_methods_outside_the_test_paths(): void
    {
        $this->testPaths = ['*/Testing/stubs/tests/*'];

        $this->analyse([self::APP_FILE, self::TEST_FILE], $this->appFileErrors());
    }

    #[Test]
    public function resolves_a_relative_test_path_against_the_working_directory(): void
    {
        $this->testPaths = ['tests/*'];
        $this->workingDirectory = __DIR__ . '/stubs';

        $this->analyse([self::APP_FILE, self::TEST_FILE], $this->appFileErrors());
    }

    #[Test]
    public function treats_any_file_under_a_tests_directory_as_a_test_by_default(): void
    {
        $this->analyse([self::APP_FILE, self::TEST_FILE], []);
    }

    #[Test]
    public function reports_a_file_outside_any_tests_directory_by_default(): void
    {
        $directory = sys_get_temp_dir() . '/facade-spy-' . bin2hex(random_bytes(4));
        mkdir($directory);
        $this->copiedAppFile = "{$directory}/FacadeSpyInApp.php";
        copy(self::APP_FILE, $this->copiedAppFile);

        $this->analyse([$this->copiedAppFile], $this->appFileErrors());
    }

    /**
     * @return list<array{string, int}>
     */
    private function appFileErrors(): array
    {
        return [
            ['Call to Mockery spy method ' . Log::class . '::shouldHaveReceived() ' . self::OUTSIDE_TESTS . '.', 14],
            ['Call to Mockery spy method ' . Cache::class . '::ShouldNotHaveReceived() ' . self::OUTSIDE_TESTS . '.', 15],
            ['Call to Mockery spy method ' . Log::class . '::shouldHaveReceived() ' . self::OUTSIDE_TESTS . '.', 18],
        ];
    }
}
