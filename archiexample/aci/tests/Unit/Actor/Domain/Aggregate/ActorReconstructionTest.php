<?php

declare(strict_types=1);

namespace App\Tests\Unit\Actor\Domain\Aggregate;

use DateTime;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Actor\Domain\Data\ActorTypeMap;

final class ActorReconstructionTest extends TestCase
{
    public function testItCreatesFromPrimitives(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $createdAt = new DateTime('2024-01-02 03:04:05');
        $updatedAt = new DateTime('2024-02-03 04:05:06');

        $actor = Actor::createFromPrimitives(
            42,
            $uuid,
            'Alice',
            'Description',
            ActorTypeMap::PERSON,
            [ActorRoleMap::OWNER],
            3,
            $createdAt,
            $updatedAt,
        );

        self::assertSame(42, $actor->getId()->getValue());
        self::assertSame($uuid, $actor->getUuid()->getValue());
        self::assertSame('Alice', $actor->getName()->getValue());
        self::assertSame(3, $actor->getVersion()->getValue());
        self::assertSame($createdAt->format('Y-m-d H:i:s'), $actor->getCreatedAt()->getValue()->format('Y-m-d H:i:s'));
        self::assertSame($updatedAt->format('Y-m-d H:i:s'), $actor->getUpdatedAt()->getValue()->format('Y-m-d H:i:s'));
    }

    public function testItCreatesFromArrayOfPrimitivesWithDefaults(): void
    {
        $uuid = Uuid::uuid4()->toString();

        $actor = Actor::createFromArrayOfPrimitives([
            'id' => 7,
            'uuid' => $uuid,
            'name' => 'Bob',
            'description' => 'From array',
            'type' => ActorTypeMap::ORGANIZATION,
            'roles' => [ActorRoleMap::VIEWER],
            'version' => 2,
            'createdAt' => '2024-05-06 07:08:09',
        ]);

        self::assertSame(7, $actor->getId()->getValue());
        self::assertSame($uuid, $actor->getUuid()->getValue());
        self::assertNull($actor->getUpdatedAt()->getValue());
        self::assertSame('', (string) $actor->getUpdatedAt());
        self::assertSame(ActorTypeMap::ORGANIZATION, $actor->getType()->getValue());
    }
}
