<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\Presets;

use Hihaho\PhpstanRules\Tests\RunsUnderLarastan;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Override;

final class DisallowedCallPresetsLarastanTest extends DisallowedCallPresetsTestCase
{
    use RunsUnderLarastan;

    /**
     * larastan resolves a `Storage::` call to the filesystem adapter's method, so spaze names that
     * method and the facade call it came from.
     */
    #[Override]
    protected static function storageFacadeCall(string $method): string
    {
        return FilesystemAdapter::class . "::{$method}() (as " . Storage::class . "::{$method}())";
    }
}
