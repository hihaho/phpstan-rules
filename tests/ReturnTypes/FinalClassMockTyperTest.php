<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes;

use Hihaho\PhpstanRules\ReturnTypes\FinalClassMockTyper;
use Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService;
use Mockery\MockInterface;
use PHPStan\Testing\PHPStanTestCase;
use PHPStan\Type\ObjectType;
use PHPStan\Type\VerbosityLevel;
use PHPUnit\Framework\Attributes\Test;

final class FinalClassMockTyperTest extends PHPStanTestCase
{
    #[Test]
    public function narrows_only_while_dg_bypass_finals_is_installed(): void
    {
        $types = [new ObjectType(FinalService::class), new ObjectType(MockInterface::class)];
        $reflectionProvider = self::createReflectionProvider();

        $this->assertSame(FinalService::class . '&' . MockInterface::class, new FinalClassMockTyper($reflectionProvider)->intersect($types)?->describe(VerbosityLevel::precise()));
        $this->assertNull(new FinalClassMockTyper($reflectionProvider, 'Missing\BypassFinals')->intersect($types));
    }
}
