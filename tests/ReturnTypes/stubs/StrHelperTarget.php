<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes\stubs;

use function PHPStan\Testing\assertType;

function strWithAnArgument(string $string, ?string $nullable, mixed $mixed): void
{
    assertType('Illuminate\Support\Stringable', str('x'));
    assertType('Illuminate\Support\Stringable', str($string));
    assertType('Illuminate\Support\Stringable', str($nullable));
    assertType('Illuminate\Support\Stringable', str($mixed));
    assertType('Illuminate\Support\Stringable', str(null));
    assertType('Illuminate\Support\Stringable', str(string: $nullable));
    assertType('Illuminate\Support\Stringable', \str($nullable)->trim());
}
