<?php declare(strict_types=1);

namespace App\Presets;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon as IlluminateCarbon;

final class CarbonStrictModeStub
{
    /**
     * @param class-string<CarbonImmutable> $class
     */
    public function parse(string $value, string $class): void
    {
        CarbonImmutable::createFromFormat('Y-m-d', $value)->isPast();
        Carbon::create(2024, 2, 29)->isPast();
        IlluminateCarbon::createFromFormat('Y-m-d', $value)->isPast();
        CarbonImmutable::make($value)->isPast();
        $class::createFromFormat('Y-m-d', $value)->isPast();
    }
}
