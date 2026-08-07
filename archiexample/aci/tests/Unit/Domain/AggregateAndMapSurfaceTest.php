<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain;

use PHPUnit\Framework\TestCase;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorDescription;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleActorUuid;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleItemUuid;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleRole;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleUuid;
use Src\Actor\Domain\Aggregate\ActorName;
use Src\Actor\Domain\Aggregate\ActorRoles;
use Src\Actor\Domain\Aggregate\ActorType;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Actor\Domain\Data\ActorTypeMap;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Aggregate\CollectionDescription;
use Src\Collection\Domain\Aggregate\CollectionName;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Aggregate\ItemDescription;
use Src\Item\Domain\Aggregate\ItemName;
use Src\Item\Domain\Aggregate\ItemStatus;
use Src\Item\Domain\Aggregate\ItemType;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;

final class AggregateAndMapSurfaceTest extends TestCase
{
    public function testAggregateGetIdAndEnumeratedCreateEmpty(): void
    {
        $actor = Actor::create(
            ActorUuid::createNew(),
            ActorName::create('Surface Actor'),
            ActorDescription::create('desc'),
            ActorType::create(ActorTypeMap::PERSON),
            ActorRoles::create([ActorRoleMap::OWNER]),
        );
        self::assertTrue($actor->getId()->isEmpty());

        $item = Item::create(
            ItemUuid::createNew(),
            ItemName::create('Surface Item'),
            ItemDescription::create('desc'),
            ItemStatus::create(ItemStatusMap::PLANNED),
            ItemType::create(ItemTypeMap::MATERIAL),
        );
        self::assertTrue($item->getId()->isEmpty());

        $collection = Collection::create(
            CollectionUuid::createNew(),
            CollectionName::create('Surface Collection'),
            CollectionDescription::create('desc'),
        );
        self::assertTrue($collection->getId()->isEmpty());

        $assignment = ActorItemRole::create(
            ActorItemRoleUuid::createNew(),
            ActorItemRoleActorUuid::create($actor->getUuid()->getValue()),
            ActorItemRoleItemUuid::create($item->getUuid()->getValue()),
            ActorItemRoleRole::create(ActorRoleMap::VIEWER),
        );
        self::assertTrue($assignment->getId()->isEmpty());

        self::assertSame(ActorTypeMap::PERSON, ActorType::createEmpty()->getValue());
        self::assertSame(ItemStatusMap::PLANNED, ItemStatus::createEmpty()->getValue());
        self::assertSame(ItemTypeMap::MATERIAL, ItemType::createEmpty()->getValue());
    }

    public function testMapInitialHelpers(): void
    {
        self::assertSame(ActorTypeMap::PERSON, ActorTypeMap::getInitialType());
        self::assertSame(ItemStatusMap::PLANNED, ItemStatusMap::getInitialStatus());
        self::assertSame(ItemTypeMap::MATERIAL, ItemTypeMap::getInitialType());
    }
}
