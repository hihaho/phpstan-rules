<?php declare(strict_types=1);

namespace Tests\Presets\FacadeSpy;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

final class LogSpyAssertions
{
    public function test_asserts_on_spied_facades(): void
    {
        Log::spy();
        Cache::spy();

        Log::shouldHaveReceived('info')->once()->with('logged');
        Log::shouldHaveReceived('info', ['logged'])->twice();
        Log::shouldNotHaveReceived('error');
        Log::shouldNotHaveReceived('error', ['failed']);
        Cache::shouldHaveReceived('put')->atLeast()->once();

        Log::shouldHaveRecieved('info');
        Log::shouldHaveReceived('info')->onse();
        PlainService::shouldHaveReceived('info');
    }
}

final class PlainService {}
