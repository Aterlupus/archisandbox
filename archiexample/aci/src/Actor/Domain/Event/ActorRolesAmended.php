<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Event;

use Src\Actor\Domain\Aggregate\Actor;
use Src\Shared\Domain\Event\DomainEventInterface;

readonly class ActorRolesAmended implements DomainEventInterface
{
    public function __construct(
        private Actor $actor,
    ) {}

    public function getActor(): Actor
    {
        return $this->actor;
    }
}
