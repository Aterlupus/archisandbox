<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus;

use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;
use Src\Shared\Domain\Bus\EventBusInterface;
use Src\Shared\Domain\Event\EventInterface;

trait EventBusTrait
{
    public function dispatchAggregatedEvents(AbstractAggregateArrayObject $aggregateObject): void
    {
        self::getEventBus()->dispatchAggregatedEvents($aggregateObject);
    }

    public static function dispatchEvents(array $events): void
    {
        foreach ($events as $event) {
            self::dispatchEvent($event);
        }
    }

    public static function dispatchEvent(EventInterface $event): void
    {
        self::getEventBus()->dispatch($event);
    }

    private static function getEventBus(): EventBusInterface
    {
        static $eventBus;

        if (false === isset($eventBus)) {
            $eventBus = app(EventBusInterface::class);
        }

        return $eventBus;
    }
}
