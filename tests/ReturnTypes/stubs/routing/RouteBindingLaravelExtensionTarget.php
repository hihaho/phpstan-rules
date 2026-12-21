<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\routing;

use Illuminate\Http\Request;

use function PHPStan\Testing\assertType;

/**
 * Regression guard for the Laravel-extension environments. larastan and calebdw/phpstan-laravel each
 * ship their own broad `Request::route()` return type (`object|string|null`), and larastan changes how
 * facade calls surface from the default analysis parser. This asserts the bound model still wins
 * under both.
 */
final class RouteBindingLaravelExtensionTarget
{
    public function exercise(Request $request): void
    {
        assertType(Video::class, $request->route('video'));
        assertType(Locale::class, $request->route('locale'));
        assertType(Subtitle::class, $request->route('subtitle'));

        // Inherited boot() binding, resolved under both extensions too.
        assertType(Locale::class, $request->route('inherited'));
    }
}
