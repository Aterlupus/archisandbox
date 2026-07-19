<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Event;

use Src\Aci\Domain\Aggregate\Collection\Collection;
use Src\Shared\Domain\Event\DomainEventInterface;

readonly class CollectionItemRemoved implements DomainEventInterface
{
    public function __construct(
        private Collection $collection,
        private string $itemUuid,
    ) {}

    public function getCollection(): Collection
    {
        return $this->collection;
    }

    public function getItemUuid(): string
    {
        return $this->itemUuid;
    }
}
