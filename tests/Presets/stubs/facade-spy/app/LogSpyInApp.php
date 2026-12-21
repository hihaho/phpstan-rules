<?php declare(strict_types=1);

namespace App\Presets\FacadeSpy;

use Illuminate\Support\Facades\Log;

final class LogSpyInApp
{
    public function handle(): void
    {
        Log::shouldHaveReceived('info');
    }
}
