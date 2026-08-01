<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus;

use RuntimeException;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Application\CQRS\QueryInterface;

readonly class SymfonyQueryBus implements QueryBusInterface
{
    /**
     * @param iterable<object> $handlers
     */
    public function __construct(
        private iterable $handlers,
    ) {}

    public function dispatch(QueryInterface $query): mixed
    {
        foreach ($this->handlers as $handler) {
            $handledQuery = preg_replace('/Handler$/', '', $handler::class);
            if ($handledQuery === $query::class) {
                return $handler($query);
            }
        }

        throw new RuntimeException(sprintf('Handler for query "%s" was not found.', $query::class));
    }
}
