<?php declare(strict_types=1);

namespace App\Presets\FinalClassMocks;

use Mockery;
use Mockery\MockInterface;
use Orchestra\Testbench\TestCase;

final class Invoicer
{
    public function send(int $invoiceId): bool
    {
        return $invoiceId > 0;
    }
}

abstract class InvoicerDoublesTest extends TestCase
{
    public function test_doubles(): void
    {
        $this->mock(Invoicer::class)->shouldReceive('send')->once()->andReturnTrue();
        $this->partialMock(Invoicer::class, function (MockInterface $mock): void {});
        $this->spy(Invoicer::class)->shouldHaveReceived('send');
        $this->createStub(Invoicer::class)->method('send')->willReturn(true);
        self::createConfiguredStub(Invoicer::class, ['send' => true]);
        $this->createMock(Invoicer::class)->expects(self::once())->method('send');
        Mockery::mock(Invoicer::class)->shouldReceive('send');
        $this->sendFirst($this->mock(Invoicer::class));

        $this->mock(Invoicer::class)->shouldRecieve('send');
        $this->createStub(Invoicer::class)->send('first');
        $this->createPartialMock(Invoicer::class, ['send'], 'extra');
    }

    private function sendFirst(Invoicer $invoicer): bool
    {
        return $invoicer->send(1);
    }
}
