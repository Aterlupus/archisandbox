<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Event;

use Src\Aic\Domain\Aggregate\Collection\CollectionUuid;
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
