<?php declare(strict_types=1);

namespace Tests\FacadeSpy;

use Illuminate\Support\Facades\Log;

final class SpiedFacadeAssertions
{
    public function test_logs(): void
    {
        Log::spy();

        Log::shouldHaveReceived('info');
        Log::shouldNotHaveReceived('error');
    }
}
