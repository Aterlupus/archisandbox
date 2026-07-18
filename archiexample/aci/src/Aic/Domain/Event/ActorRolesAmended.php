<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Event;

use Src\Aic\Domain\Aggregate\Actor\Actor;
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
