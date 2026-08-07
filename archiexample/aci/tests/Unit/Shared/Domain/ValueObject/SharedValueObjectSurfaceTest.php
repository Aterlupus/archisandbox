<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain\ValueObject;

use DateTime;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Src\Actor\Domain\Aggregate\ActorCreatedAt;
use Src\Actor\Domain\Aggregate\ActorDescription;
use Src\Actor\Domain\Aggregate\ActorRoles;
use Src\Actor\Domain\Aggregate\ActorUpdatedAt;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\Aggregate\ActorVersion;
use Src\Actor\Domain\Data\ActorRoleMap;

final class SharedValueObjectSurfaceTest extends TestCase
{
    public function testStringValueObjectHelpers(): void
    {
        $many = ActorDescription::createMany(['a', 'b']);
        self::assertCount(2, $many);
        self::assertSame('a', $many[0]->getValue());
        self::assertSame('b', (string) $many[1]);
        self::assertSame('b', $many[1]->jsonSerialize());
        self::assertSame('b', $many[1]->getSerializableValue());
    }

    public function testUuidCreateNewAndIntegerSerializable(): void
    {
        $uuid = ActorUuid::createNew();
        self::assertTrue(Uuid::isValid($uuid->getValue()));
        self::assertSame(3, ActorVersion::create(3)->getSerializableValue());
    }

    public function testDateTimeValueObjectSurfaces(): void
    {
        $created = ActorCreatedAt::createEmpty();
        self::assertSame(0, $created->getValue()->getTimestamp());
        self::assertSame('1970-01-01 00:00:00', (string) $created);
        self::assertSame('1970-01-01 00:00:00', $created->getSerializableValue());

        $updated = ActorUpdatedAt::create(null);
        self::assertTrue($updated->isNull());
        self::assertFalse($updated->isNotNull());
        self::assertSame('', (string) $updated);
        self::assertNull($updated->getSerializableValue());

        $fromString = ActorUpdatedAt::createFromString('2024-03-04 05:06:07');
        self::assertFalse($fromString->isNull());
        self::assertSame('2024-03-04 05:06:07', (string) $fromString);
        self::assertNull(ActorUpdatedAt::createFromString(null)->getValue());

        $now = ActorCreatedAt::createNow();
        self::assertInstanceOf(DateTime::class, $now->getValue());
    }

    public function testStringCollectionIteratorAndEquals(): void
    {
        $roles = ActorRoles::create([ActorRoleMap::OWNER, ActorRoleMap::VIEWER]);
        $values = [];
        foreach ($roles as $key => $role) {
            $values[$key] = $role;
        }
        self::assertSame([ActorRoleMap::OWNER, ActorRoleMap::VIEWER], $values);
        self::assertSame(2, $roles->count());
        self::assertSame('owner,viewer', (string) $roles);
        self::assertSame([ActorRoleMap::OWNER, ActorRoleMap::VIEWER], $roles->getSerializableValue());
        self::assertTrue($roles->equals(ActorRoles::create([ActorRoleMap::OWNER, ActorRoleMap::VIEWER])));
        self::assertFalse($roles->equals(ActorRoles::create([ActorRoleMap::OWNER])));
    }
}
