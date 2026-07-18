<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Bus;

use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;
use Src\Shared\Domain\Event\EventInterface;

interface EventBusInterface
{
    public function dispatchAggregatedEvents(AbstractAggregateArrayObject $aggregateObject): void;

    public function dispatchMany(array $events): void;

    public function dispatch(EventInterface $event): void;
}
