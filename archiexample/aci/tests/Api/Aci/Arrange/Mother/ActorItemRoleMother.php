<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Arrange\Mother;

use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use Src\Aci\Domain\Aggregate\Actor\Actor;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRoleActorUuid;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRoleItemUuid;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRoleRole;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRoleUuid;
use Src\Aci\Domain\Aggregate\Item\Item;
use Src\Aci\Domain\Data\ActorRoleMap;

final class ActorItemRoleMother extends AbstractMother
{
    public static function create(
        Actor $actor,
        Item $item,
        string $role = ActorRoleMap::VIEWER,
    ): ActorItemRole {
        $actorItemRole = ActorItemRole::create(
            ActorItemRoleUuid::createNew(),
            ActorItemRoleActorUuid::create($actor->getUuid()->getValue()),
            ActorItemRoleItemUuid::create($item->getUuid()->getValue()),
            ActorItemRoleRole::create($role),
        );

        self::save($actorItemRole);

        return $actorItemRole;
    }
}
