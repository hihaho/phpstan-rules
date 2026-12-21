<?php declare(strict_types=1);

namespace App\Presets;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;

final class StrictModeOffStub
{
    public function boot(): void
    {
        CarbonImmutable::useStrictMode(false);
        Date::useStrictMode(false);
        Date::useStrictMode(true);
    }
}
