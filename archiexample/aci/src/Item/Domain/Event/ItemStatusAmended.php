<?php
declare(strict_types=1);

namespace Src\Item\Domain\Event;

use Src\Item\Domain\Aggregate\Item;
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
