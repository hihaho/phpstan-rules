<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks;

use Closure;
use Countable;
use Illuminate\Foundation\Testing\TestCase;
use Missing\Service;
use Mockery;
use Mockery\MockInterface;
use Orchestra\Testbench\TestCase as TestbenchTestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase as PhpUnitTestCase;

use function PHPStan\Testing\assertType;

final class FinalService
{
    public function run(): int
    {
        return 1;
    }
}

final class OtherFinalService {}

class OpenService {}

enum ServiceStatus
{
    case Active;
}

abstract class LaravelDoublesTest extends TestCase
{
    public function exercise(): void
    {
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface', $this->mock(FinalService::class));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface', $this->partialMock(FinalService::class));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface', $this->spy(FinalService::class, function (MockInterface $mock): void {}));
        assertType('int', $this->mock(FinalService::class)->run());
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\OpenService&Mockery\MockInterface', $this->mock(OpenService::class));
    }
}

/**
 * Orchestra Testbench uses the container trait without extending Laravel's test case.
 */
abstract class TestbenchDoublesTest extends TestbenchTestCase
{
    public function exercise(): void
    {
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface', $this->mock(FinalService::class));
    }
}

abstract class PhpUnitDoublesTest extends PhpUnitTestCase
{
    public function exercise(): void
    {
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&PHPUnit\Framework\MockObject\Stub', $this->createStub(FinalService::class));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&PHPUnit\Framework\MockObject\Stub', self::createStub(FinalService::class));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&PHPUnit\Framework\MockObject\Stub', static::createConfiguredStub(FinalService::class, ['run' => 2]));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&PHPUnit\Framework\MockObject\MockObject', $this->createMock(FinalService::class));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&PHPUnit\Framework\MockObject\MockObject', $this->createConfiguredMock(FinalService::class, ['run' => 2]));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&PHPUnit\Framework\MockObject\MockObject', $this->createPartialMock(FinalService::class, ['run']));
        assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\OpenService&PHPUnit\Framework\MockObject\Stub', $this->createStub(OpenService::class));
        assertType('*NEVER*', $this->createMock(Closure::class));
    }
}

abstract class OwnMockHelperTest extends PhpUnitTestCase
{
    public function exercise(): void
    {
        assertType('Mockery\MockInterface', $this->mock(FinalService::class));
    }

    /**
     * @param  class-string  $className
     */
    protected function mock(string $className): MockInterface
    {
        return Mockery::mock($className);
    }
}

/**
 * @param  class-string<FinalService>|class-string<OpenService>  $either
 */
function mockery(string $either, bool $flag): void
{
    assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface', Mockery::mock(FinalService::class));
    assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface', Mockery::spy(FinalService::class));
    assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface', Mockery::mock(FinalService::class, [])->makePartial());
    assertType('Mockery\MockInterface', Mockery::mock(OpenService::class));
    assertType('Mockery\MockInterface', Mockery::mock(ServiceStatus::class));
    assertType('Mockery\MockInterface', Mockery::mock($either));
    assertType('(Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface)|(Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\OtherFinalService&Mockery\MockInterface)', Mockery::mock($flag ? FinalService::class : OtherFinalService::class));
    assertType('Mockery\MockInterface', Mockery::mock($flag ? FinalService::class : OpenService::class));
    assertType('Mockery\MockInterface', Mockery::mock('alias:' . FinalService::class));
    assertType('Mockery\MockInterface', Mockery::mock('Missing\Service'));
    assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface', Mockery::mock('\\' . FinalService::class));
    assertType('array{Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface}', phpDoc(null));
}

/**
 * @param  FinalService&MockObject  $stubbed
 * @return array{FinalService&MockInterface}
 */
function phpDoc(mixed $stubbed): array
{
    assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&PHPUnit\Framework\MockObject\MockObject', $stubbed);

    /** @var FinalService&MockInterface $mocked */
    $mocked = Mockery::mock(FinalService::class);
    assertType('Hihaho\PhpstanRules\Tests\ReturnTypes\stubs\mocks\FinalService&Mockery\MockInterface', $mocked);

    /** @var FinalService&Countable $impossible */
    $impossible = Mockery::mock(FinalService::class);
    assertType('*NEVER*', $impossible);

    /** @var Service&MockInterface $unknown */
    $unknown = Mockery::mock(FinalService::class);
    assertType('Missing\Service&Mockery\MockInterface', $unknown);

    return [$mocked];
}
