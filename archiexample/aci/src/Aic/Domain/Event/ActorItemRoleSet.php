<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Event;

use Src\Aic\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Shared\Domain\Event\DomainEventInterface;

readonly class ActorItemRoleSet implements DomainEventInterface
{
    public function __construct(
        private ActorItemRole $actorItemRole,
        private string $actorUuid,
    ) {}

    public function getActorItemRole(): ActorItemRole
    {
        return $this->actorItemRole;
    }

    public function getActorUuid(): string
    {
        return $this->actorUuid;
    }
}
