<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus;

use Psr\Container\ContainerInterface;
use RuntimeException;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Application\CQRS\QueryInterface;

readonly class SymfonyQueryBus implements QueryBusInterface
{
    public function __construct(
        private ContainerInterface $handlers,
    ) {}

    public function dispatch(QueryInterface $query): mixed
    {
        $handlerId = $query::class.'Handler';
        if (false === $this->handlers->has($handlerId)) {
            throw new RuntimeException(sprintf('Handler for query "%s" was not found.', $query::class));
        }

        return ($this->handlers->get($handlerId))($query);
    }
}
