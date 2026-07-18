<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Event;

use Src\Aic\Domain\Aggregate\Collection\Collection;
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
