<?php

declare(strict_types=1);

namespace App\Tests\Unit\Actor\Domain\Aggregate;

use DateTime;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Domain\Data\ActorRoleMap;

final class ActorItemRoleReconstructionTest extends TestCase
{
    public function testItCreatesFromPrimitives(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $actorUuid = Uuid::uuid4()->toString();
        $itemUuid = Uuid::uuid4()->toString();
        $createdAt = new DateTime('2024-01-02 03:04:05');
        $updatedAt = new DateTime('2024-02-03 04:05:06');

        $role = ActorItemRole::createFromPrimitives(
            8,
            $uuid,
            $actorUuid,
            $itemUuid,
            ActorRoleMap::CONSUMER,
            2,
            $createdAt,
            $updatedAt,
        );

        self::assertSame(8, $role->getId()->getValue());
        self::assertSame($uuid, $role->getUuid()->getValue());
        self::assertSame($actorUuid, $role->getActorUuid()->getValue());
        self::assertSame($itemUuid, $role->getItemUuid()->getValue());
        self::assertSame(ActorRoleMap::CONSUMER, $role->getRole()->getValue());
        self::assertNotNull($role->getUpdatedAt()->getValue());
    }

    public function testItCreatesFromArrayOfPrimitivesWithDefaults(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $actorUuid = Uuid::uuid4()->toString();
        $itemUuid = Uuid::uuid4()->toString();

        $role = ActorItemRole::createFromArrayOfPrimitives([
            'id' => 1,
            'uuid' => $uuid,
            'actorUuid' => $actorUuid,
            'itemUuid' => $itemUuid,
            'role' => ActorRoleMap::PRODUCER,
            'version' => 1,
            'createdAt' => '2024-05-06 07:08:09',
        ]);

        self::assertSame(1, $role->getId()->getValue());
        self::assertNull($role->getUpdatedAt()->getValue());
        self::assertSame(ActorRoleMap::PRODUCER, $role->getRole()->getValue());
    }
}
