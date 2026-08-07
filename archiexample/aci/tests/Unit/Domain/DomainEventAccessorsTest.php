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
use Src\Actor\Domain\Event\ActorCreated;
use Src\Actor\Domain\Event\ActorDeleted;
use Src\Actor\Domain\Event\ActorItemRoleRemoved;
use Src\Actor\Domain\Event\ActorItemRoleSet;
use Src\Actor\Domain\Event\ActorRolesAmended;
use Src\Actor\Domain\Event\ActorUpdated;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Aggregate\CollectionDescription;
use Src\Collection\Domain\Aggregate\CollectionName;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Collection\Domain\Event\CollectionCreated;
use Src\Collection\Domain\Event\CollectionDeleted;
use Src\Collection\Domain\Event\CollectionItemAdded;
use Src\Collection\Domain\Event\CollectionItemRemoved;
use Src\Collection\Domain\Event\CollectionUpdated;
use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Aggregate\ItemDescription;
use Src\Item\Domain\Aggregate\ItemName;
use Src\Item\Domain\Aggregate\ItemStatus;
use Src\Item\Domain\Aggregate\ItemType;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;
use Src\Item\Domain\Event\ItemCreated;
use Src\Item\Domain\Event\ItemDeleted;
use Src\Item\Domain\Event\ItemStatusAmended;
use Src\Item\Domain\Event\ItemUpdated;

final class DomainEventAccessorsTest extends TestCase
{
    public function testActorDomainEventAccessors(): void
    {
        $actor = $this->createActor();
        $actorUuid = $actor->getUuid()->getValue();
        $itemUuid = '22222222-2222-2222-2222-222222222222';

        self::assertSame($actor, (new ActorCreated($actor))->getActor());
        self::assertSame($actor, (new ActorUpdated($actor))->getActor());
        self::assertSame($actor, (new ActorRolesAmended($actor))->getActor());
        self::assertSame($actor->getUuid(), (new ActorDeleted($actor->getUuid()))->getUuid());

        $assignment = ActorItemRole::create(
            ActorItemRoleUuid::createNew(),
            ActorItemRoleActorUuid::create($actorUuid),
            ActorItemRoleItemUuid::create($itemUuid),
            ActorItemRoleRole::create(ActorRoleMap::OWNER),
        );
        $roleSet = new ActorItemRoleSet($assignment, $actorUuid);
        self::assertSame($assignment, $roleSet->getActorItemRole());
        self::assertSame($actorUuid, $roleSet->getActorUuid());

        $roleRemoved = new ActorItemRoleRemoved($actorUuid, $itemUuid);
        self::assertSame($actorUuid, $roleRemoved->getActorUuid());
        self::assertSame($itemUuid, $roleRemoved->getItemUuid());
    }

    public function testItemDomainEventAccessors(): void
    {
        $item = $this->createItem();

        self::assertSame($item, (new ItemCreated($item))->getItem());
        self::assertSame($item, (new ItemUpdated($item))->getItem());
        self::assertSame($item, (new ItemStatusAmended($item))->getItem());
        self::assertSame($item->getUuid(), (new ItemDeleted($item->getUuid()))->getUuid());
    }

    public function testCollectionDomainEventAccessors(): void
    {
        $collection = $this->createCollection();
        $itemUuid = '33333333-3333-3333-3333-333333333333';

        self::assertSame($collection, (new CollectionCreated($collection))->getCollection());
        self::assertSame($collection, (new CollectionUpdated($collection))->getCollection());
        self::assertSame($collection->getUuid(), (new CollectionDeleted($collection->getUuid()))->getUuid());

        $added = new CollectionItemAdded($collection, $itemUuid);
        self::assertSame($collection, $added->getCollection());
        self::assertSame($itemUuid, $added->getItemUuid());

        $removed = new CollectionItemRemoved($collection, $itemUuid);
        self::assertSame($collection, $removed->getCollection());
        self::assertSame($itemUuid, $removed->getItemUuid());
    }

    private function createActor(): Actor
    {
        return Actor::create(
            ActorUuid::createNew(),
            ActorName::create('Event Actor'),
            ActorDescription::create('desc'),
            ActorType::create(ActorTypeMap::PERSON),
            ActorRoles::create([ActorRoleMap::OWNER]),
        );
    }

    private function createItem(): Item
    {
        return Item::create(
            ItemUuid::createNew(),
            ItemName::create('Event Item'),
            ItemDescription::create('desc'),
            ItemStatus::create(ItemStatusMap::PLANNED),
            ItemType::create(ItemTypeMap::MATERIAL),
        );
    }

    private function createCollection(): Collection
    {
        return Collection::create(
            CollectionUuid::createNew(),
            CollectionName::create('Event Collection'),
            CollectionDescription::create('desc'),
        );
    }
}
