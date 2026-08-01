<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus;

use RuntimeException;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class SymfonyCommandBus implements CommandBusInterface
{
    /**
     * @param iterable<object> $handlers
     */
    public function __construct(
        private iterable $handlers,
    ) {}

    public function dispatch(CommandInterface $command): void
    {
        foreach ($this->handlers as $handler) {
            $handledCommand = preg_replace('/Handler$/', '', $handler::class);
            if ($handledCommand === $command::class) {
                $handler($command);

                return;
            }
        }

        throw new RuntimeException(sprintf('Handler for command "%s" was not found.', $command::class));
    }
}
