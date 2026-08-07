<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Infrastructure\Bus;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Src\Shared\Application\CQRS\CommandInterface;
use Src\Shared\Application\CQRS\QueryInterface;
use Src\Shared\Infrastructure\Bus\SymfonyCommandBus;
use Src\Shared\Infrastructure\Bus\SymfonyQueryBus;
use Symfony\Component\DependencyInjection\ServiceLocator;

final class SymfonyBusHandlerLookupTest extends TestCase
{
    public function testCommandBusDispatchesByHandlerFqcn(): void
    {
        $invoked = false;
        $handler = static function (SymfonyBusLookupCommand $command) use (&$invoked): void {
            $invoked = true;
        };

        $bus = new SymfonyCommandBus(new ServiceLocator([
            SymfonyBusLookupCommandHandler::class => static fn (): callable => $handler,
        ]));

        $bus->dispatch(new SymfonyBusLookupCommand());

        self::assertTrue($invoked);
    }

    public function testCommandBusThrowsWhenHandlerMissing(): void
    {
        $bus = new SymfonyCommandBus(new ServiceLocator([]));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Handler for command "'.SymfonyBusLookupCommand::class.'" was not found.');

        $bus->dispatch(new SymfonyBusLookupCommand());
    }

    public function testQueryBusDispatchesByHandlerFqcn(): void
    {
        $handler = static fn (SymfonyBusLookupQuery $query): string => 'ok';

        $bus = new SymfonyQueryBus(new ServiceLocator([
            SymfonyBusLookupQueryHandler::class => static fn (): callable => $handler,
        ]));

        self::assertSame('ok', $bus->dispatch(new SymfonyBusLookupQuery()));
    }

    public function testQueryBusThrowsWhenHandlerMissing(): void
    {
        $bus = new SymfonyQueryBus(new ServiceLocator([]));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Handler for query "'.SymfonyBusLookupQuery::class.'" was not found.');

        $bus->dispatch(new SymfonyBusLookupQuery());
    }
}

final class SymfonyBusLookupCommand implements CommandInterface
{
}

final class SymfonyBusLookupCommandHandler
{
}

final class SymfonyBusLookupQuery implements QueryInterface
{
}

final class SymfonyBusLookupQueryHandler
{
}
