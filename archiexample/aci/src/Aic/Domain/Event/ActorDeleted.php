<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Event;

use Src\Aic\Domain\Aggregate\Actor\ActorUuid;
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
