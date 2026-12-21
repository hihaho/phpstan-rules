<?php declare(strict_types=1);

namespace App\FacadeSpy;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

final class FacadeSpyInApp
{
    public function handle(): void
    {
        Log::shouldHaveReceived('info');
        Cache::ShouldNotHaveReceived('put');

        $facade = Log::class;
        $facade::shouldHaveReceived('info');

        Log::info('logged');
        Gate::allows('view');
        Log::shouldReceive('info');
        NotAFacade::shouldHaveReceived('info');
        FacadeWithOwnSpyMethod::shouldHaveReceived('info');
    }
}

final class NotAFacade
{
    public static function shouldHaveReceived(string $method): void {}
}

final class FacadeWithOwnSpyMethod extends Facade
{
    public static function shouldHaveReceived(string $method): void {}
}
