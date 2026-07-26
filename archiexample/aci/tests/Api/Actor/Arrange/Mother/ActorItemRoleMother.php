<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Arrange\Mother;

use App\Tests\Api\Item\Arrange\Mother\ItemMother;
use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleActorUuid;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleItemUuid;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleRole;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleUuid;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Item\Domain\Aggregate\Item;

final class ActorItemRoleMother extends AbstractMother
{
    public static function create(
        ?Actor $actor = null,
        ?Item $item = null,
        string $role = ActorRoleMap::VIEWER,
    ): ActorItemRole {
        $actor ??= ActorMother::create();
        $item ??= ItemMother::create();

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
