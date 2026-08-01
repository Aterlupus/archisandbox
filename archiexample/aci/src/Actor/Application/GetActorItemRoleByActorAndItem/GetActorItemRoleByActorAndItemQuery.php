<?php
declare(strict_types=1);

namespace Src\Actor\Application\GetActorItemRoleByActorAndItem;

use Src\Shared\Application\CQRS\QueryInterface;

readonly class GetActorItemRoleByActorAndItemQuery implements QueryInterface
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
