<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes\stubs;

use function PHPStan\Testing\assertType;

/** @param list<string|null> $arguments */
function strThatMayGetNoArgument(array $arguments): void
{
    assertType('object', str());
    assertType('object', str(...$arguments));
}
