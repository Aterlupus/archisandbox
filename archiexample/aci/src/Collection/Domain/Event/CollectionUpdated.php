<?php
declare(strict_types=1);

namespace Src\Collection\Domain\Event;

use Src\Collection\Domain\Aggregate\Collection;
use Src\Shared\Domain\Event\DomainEventInterface;

readonly class CollectionUpdated implements DomainEventInterface
{
    public function __construct(
        private Collection $collection,
    ) {}

    public function getCollection(): Collection
    {
        return $this->collection;
    }
}
