<?php declare(strict_types=1);

namespace App\Presets;

use Illuminate\Foundation\Testing\TestCase;

use function Pest\Laravel\withoutMockingConsoleOutput;

abstract class ConsoleMockingTest extends TestCase
{
    public function test_switches_console_mocking_off(): void
    {
        $this->withoutMockingConsoleOutput();
        $this->mockConsoleOutput = false;
        withoutMockingConsoleOutput();
        parent::withoutMockingConsoleOutput();
    }

    public function test_asserts_on_the_pending_command(): void
    {
        $this->artisan('inspire')->assertSuccessful();
    }
}
