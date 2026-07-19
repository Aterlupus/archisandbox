<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Repository;

use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRole;

interface ActorItemRoleRepositoryInterface
{
    public function save(ActorItemRole $actorItemRole): void;

    public function findByActorAndItem(string $actorUuid, string $itemUuid): ?ActorItemRole;

    public function delete(ActorItemRole $actorItemRole): void;

    public function deleteByActorAndItem(string $actorUuid, string $itemUuid): void;
}
