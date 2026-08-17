<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus;

use Psr\Container\ContainerInterface;
use RuntimeException;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class SymfonyCommandBus implements CommandBusInterface
{
    public function __construct(
        private ContainerInterface $handlers,
    ) {}

    public function dispatch(CommandInterface $command): void
    {
        $handlerId = $command::class.'Handler';
        if (false === $this->handlers->has($handlerId)) {
            throw new RuntimeException(sprintf('Handler for command "%s" was not found.', $command::class));
        }

        ($this->handlers->get($handlerId))($command);
    }
}
