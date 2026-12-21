<?php declare(strict_types=1);

namespace App\CarbonStrictMode;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Carbon\CarbonInterval;
use Carbon\CarbonPeriod;
use Carbon\Factory;
use Illuminate\Support\Carbon as IlluminateCarbon;
use Illuminate\Support\DateFactory;
use Illuminate\Support\Facades\Date;

final class StrictModeSwitches
{
    /**
     * @param  class-string<CarbonInterface>  $class
     */
    public function turnsStrictModeOff(bool $enabled, string $class, CarbonImmutable $date, ?Carbon $maybeDate, DateFactory $dateFactory): void
    {
        Carbon::useStrictMode(false);
        CarbonImmutable::useStrictMode(false);
        IlluminateCarbon::useStrictMode(false);
        CarbonInterval::useStrictMode(false);
        CarbonPeriod::useStrictMode(false);
        Date::useStrictMode(false);
        $dateFactory->useStrictMode(false);
        $date->useStrictMode(false);
        $maybeDate?->useStrictMode(false);
        $class::useStrictMode(false);
        Carbon::useStrictMode($enabled);
        Carbon::useStrictMode(...[true]);
    }

    public function keepsStrictModeOn(Factory $separateFactory, OwnStrictMode $own): void
    {
        Carbon::useStrictMode();
        Carbon::useStrictMode(true);
        Date::useStrictMode(true);
        $separateFactory->useStrictMode(false);
        OwnStrictMode::useStrictMode(false);
        $own->useStrictMode(false);
    }
}

final class OwnStrictMode
{
    public static function useStrictMode(bool $enabled): void {}
}
