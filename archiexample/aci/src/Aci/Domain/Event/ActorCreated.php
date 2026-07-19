<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Event;

use Src\Aci\Domain\Aggregate\Actor\Actor;
use Src\Shared\Domain\Event\DomainEventInterface;

readonly class ActorCreated implements DomainEventInterface
{
    public function __construct(
        private Actor $actor,
    ) {}

    public function getActor(): Actor
    {
        return $this->actor;
    }
}
