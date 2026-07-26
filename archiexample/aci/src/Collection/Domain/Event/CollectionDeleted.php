<?php
declare(strict_types=1);

namespace Src\Collection\Domain\Event;

use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Shared\Domain\Event\DomainEventInterface;

readonly class CollectionDeleted implements DomainEventInterface
{
    public function __construct(
        private CollectionUuid $uuid,
    ) {}

    public function getUuid(): CollectionUuid
    {
        return $this->uuid;
    }
}
