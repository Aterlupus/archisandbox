<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Event;

use Src\Aci\Domain\Aggregate\Collection\Collection;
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
