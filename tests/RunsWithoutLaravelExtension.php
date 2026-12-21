<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests;

trait RunsWithoutLaravelExtension
{
    /**
     * @return list<string>
     */
    protected static function laravelExtensionConfigFiles(): array
    {
        return [];
    }
}
