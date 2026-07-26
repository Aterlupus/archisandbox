<?php
declare(strict_types=1);

namespace Src\Item\Domain\Event;

use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Shared\Domain\Event\DomainEventInterface;

readonly class ItemDeleted implements DomainEventInterface
{
    public function __construct(
        private ItemUuid $uuid,
    ) {}

    public function getUuid(): ItemUuid
    {
        return $this->uuid;
    }
}
