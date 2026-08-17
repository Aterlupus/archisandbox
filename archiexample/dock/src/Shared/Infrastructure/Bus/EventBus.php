<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus;

use Illuminate\Support\Facades\Event;
use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;
use Src\Shared\Domain\Bus\EventBusInterface;
use Src\Shared\Domain\Event\EventInterface;
use Src\Shared\Domain\Transaction\TransactionManager;

class EventBus implements EventBusInterface
{
    public function dispatchAggregatedEvents(AbstractAggregateArrayObject $aggregateObject): void
    {
        $this->dispatchMany(
            $aggregateObject->pullDomainEvents()
        );
    }

    public function dispatchMany(array $events): void
    {
        foreach ($events as $event) {
            $this->dispatch($event);
        }
    }

    public function dispatch(EventInterface $event): void
    {
        if (TransactionManager::isDuringTransaction()) {
            TransactionManager::addDomainEventToTransaction($event);
        } else {
            Event::dispatch($event);
        }
    }
}
