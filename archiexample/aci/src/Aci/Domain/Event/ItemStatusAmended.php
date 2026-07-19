<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Event;

use Src\Aci\Domain\Aggregate\Item\Item;
use Src\Shared\Domain\Event\DomainEventInterface;

readonly class ItemStatusAmended implements DomainEventInterface
{
    public function __construct(
        private Item $item,
    ) {}

    public function getItem(): Item
    {
        return $this->item;
    }
}
