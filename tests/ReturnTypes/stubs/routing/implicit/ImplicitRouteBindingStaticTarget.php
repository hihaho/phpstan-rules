<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\routing\implicit;

use Illuminate\Http\Request;

use function PHPStan\Testing\assertType;

/**
 * The same implicit-binding resolution without a Laravel extension, so the skip cases assert a
 * stable default route() type string (larastan and calebdw/phpstan-laravel return a benevolent union).
 */
final class ImplicitRouteBindingStaticTarget
{
    public function exercise(Request $request): void
    {
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\routing\implicit\Video', $request->route('video'));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\routing\implicit\AdaptiveLearningSubject', $request->route('adaptive_learning_subject'));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\routing\implicit\VideoContainer', $request->route('videoContainer'));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\routing\implicit\Apple|Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\routing\implicit\Banana', $request->route('item'));

        // An optional {param?} segment is narrowed to the non-null model (documented over-claim).
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\routing\implicit\Video', $request->route('optionalVideo'));

        // A closure action, a non-model type-hint, and an unknown parameter are not narrowed.
        assertType('object|string|null', $request->route('ping'));
        assertType('object|string|null', $request->route('loose'));
        assertType('object|string|null', $request->route('unknown'));
    }
}
