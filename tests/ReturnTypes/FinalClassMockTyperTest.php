<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes;

use Hihaho\PhpstanRules\ReturnTypes\FinalClassMockTyper;
use Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService;
use Mockery\MockInterface;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Testing\PHPStanTestCase;
use PHPStan\Type\Constant\ConstantStringType;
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

    #[Test]
    public function types_a_double_only_while_dg_bypass_finals_is_installed(): void
    {
        $firstArg = new Arg(new ClassConstFetch(new Name(FinalService::class), 'class'));
        $scope = self::createStub(Scope::class);
        $scope->method('getType')->willReturn(new ConstantStringType(FinalService::class));
        $reflectionProvider = self::createReflectionProvider();

        $this->assertSame(FinalService::class . '&' . MockInterface::class, new FinalClassMockTyper($reflectionProvider)->type($firstArg, $scope, MockInterface::class)?->describe(VerbosityLevel::precise()));
        $this->assertNull(new FinalClassMockTyper($reflectionProvider, 'Missing\BypassFinals')->type($firstArg, $scope, MockInterface::class));
    }
}
