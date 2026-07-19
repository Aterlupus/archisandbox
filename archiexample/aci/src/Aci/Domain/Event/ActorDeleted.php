<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Event;

use Src\Aci\Domain\Aggregate\Actor\ActorUuid;
use Src\Shared\Domain\Event\DomainEventInterface;

readonly class ActorDeleted implements DomainEventInterface
{
    public function __construct(
        private ActorUuid $uuid,
    ) {}

    public function getUuid(): ActorUuid
    {
        return $this->uuid;
    }
}
