<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\carbon;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon as IlluminateCarbon;

use function PHPStan\Testing\assertType;

final class CarbonStrictModeTarget
{
    public function everyCoveredMethodLosesNull(string $value): void
    {
        assertType('Carbon\CarbonImmutable', CarbonImmutable::create(2024, 2, 29));
        assertType('Carbon\Carbon', Carbon::create(2024, 2, 29));
        assertType('Carbon\CarbonImmutable', CarbonImmutable::createSafe(2024, 2, 29));
        assertType('Carbon\CarbonImmutable', CarbonImmutable::createFromFormat('Y-m-d', $value));
        assertType('Carbon\Carbon', Carbon::createFromFormat('Y-m-d', $value));
        assertType('Carbon\CarbonImmutable', CarbonImmutable::rawCreateFromFormat('Y-m-d', $value));
        assertType('Carbon\CarbonImmutable', CarbonImmutable::createFromIsoFormat('YYYY-MM-DD', $value));
        assertType('Carbon\CarbonImmutable', CarbonImmutable::createFromLocaleFormat('d F Y', 'nl', $value));
        assertType('Carbon\CarbonImmutable', CarbonImmutable::createFromLocaleIsoFormat('D MMMM YYYY', 'nl', $value));
    }

    public function inheritingSubclassKeepsItsName(string $value): void
    {
        assertType('Illuminate\Support\Carbon', IlluminateCarbon::createFromFormat('Y-m-d', $value));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\carbon\AppDate', AppDate::createFromFormat('Y-m-d', $value));
    }

    public function makeStaysNullable(string $value): void
    {
        assertType('Carbon\CarbonImmutable|null', CarbonImmutable::make($value));
    }

    public function overridingSubclassStaysNullable(string $value): void
    {
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\carbon\NullableDate|null', NullableDate::createFromFormat('Y-m-d', $value));
    }

    /**
     * @param class-string<CarbonImmutable> $immutableClass
     * @param class-string<CarbonInterface> $interfaceClass
     */
    public function callOnAnExpressionStaysNullable(string $value, string $immutableClass, string $interfaceClass, CarbonImmutable $date): void
    {
        assertType('Carbon\CarbonImmutable|null', $immutableClass::createFromFormat('Y-m-d', $value));
        assertType('Carbon\CarbonImmutable|null', $date::createFromFormat('Y-m-d', $value));
        assertType('Carbon\CarbonInterface|null', $interfaceClass::createFromFormat('Y-m-d', $value));
    }
}

class AppDate extends CarbonImmutable
{
    public static function fromValue(string $value): void
    {
        // self:: and parent:: forward the called class, so all three return static.
        assertType('static(Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\carbon\AppDate)', static::createFromFormat('Y-m-d', $value));
        assertType('static(Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\carbon\AppDate)', self::createFromFormat('Y-m-d', $value));
        assertType('static(Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\carbon\AppDate)', parent::createFromFormat('Y-m-d', $value));
    }
}

final class NullableDate extends CarbonImmutable
{
    public static function createFromFormat($format, $time, $timezone = null): ?static
    {
        return null;
    }
}
