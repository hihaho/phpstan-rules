<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\artisan;

use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Testing\PendingCommand;
use Orchestra\Testbench\TestCase as TestbenchTestCase;

use function Pest\Laravel\artisan;
use function PHPStan\Testing\assertType;

abstract class ArtisanLaravelTest extends TestCase
{
    public function exercise(): void
    {
        assertType(PendingCommand::class, $this->artisan('inspire'));
        assertType(PendingCommand::class, $this->artisan('inspire', ['--quiet' => true]));
    }
}

/**
 * Orchestra Testbench uses the console trait without extending Laravel's test case.
 */
abstract class ArtisanTestbenchTest extends TestbenchTestCase
{
    public function exercise(): void
    {
        assertType(PendingCommand::class, $this->artisan('inspire'));
    }
}

/**
 * A test class that turns console mocking off in its declaration keeps Laravel's type.
 */
abstract class ArtisanUnmockedTest extends TestCase
{
    /**
     * @var bool
     */
    public $mockConsoleOutput = false;

    public function exercise(): void
    {
        assertType('Illuminate\Testing\PendingCommand|int', $this->artisan('inspire'));
    }
}

/**
 * An override that returns the exit code keeps its own type.
 */
abstract class ArtisanExitCodeTest extends TestCase
{
    /**
     * @param  array<string, mixed>  $parameters
     */
    public function artisan($command, $parameters = []): int
    {
        return 0;
    }

    public function exercise(): void
    {
        assertType('int', $this->artisan('inspire'));
    }
}

function pestArtisan(): void
{
    assertType(PendingCommand::class, artisan('inspire'));
}
