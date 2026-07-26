<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Event;

use Src\Shared\Domain\Event\DomainEventInterface;

readonly class ActorItemRoleRemoved implements DomainEventInterface
{
    public function __construct(
        private string $actorUuid,
        private string $itemUuid,
    ) {}

    public function getActorUuid(): string
    {
        return $this->actorUuid;
    }

    public function getItemUuid(): string
    {
        return $this->itemUuid;
    }
}
