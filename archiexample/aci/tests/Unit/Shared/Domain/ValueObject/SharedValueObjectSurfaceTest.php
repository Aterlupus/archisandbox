<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain\ValueObject;

use DateTime;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Src\Shared\Domain\ValueObject\DateTime\AbstractDateTimeValueObject;
use Src\Shared\Domain\ValueObject\DateTime\AbstractNullableDateTimeValueObject;
use Src\Shared\Domain\ValueObject\Integer\AbstractIntegerValueObject;
use Src\Shared\Domain\ValueObject\String\AbstractStringValueObject;
use Src\Shared\Domain\ValueObject\String\Collection\Enumerated\AbstractEnumeratedStringCollectionValueObject;
use Src\Shared\Domain\ValueObject\String\Uuid\AbstractUuidValueObject;

final class SharedValueObjectSurfaceTest extends TestCase
{
    public function testStringValueObjectHelpers(): void
    {
        $stringVo = (new readonly class('') extends AbstractStringValueObject {})::class;
        $many = $stringVo::createMany(['a', 'b']);
        self::assertCount(2, $many);
        self::assertSame('a', $many[0]->getValue());
        self::assertSame('b', (string) $many[1]);
        self::assertSame('b', $many[1]->jsonSerialize());
        self::assertSame('b', $many[1]->getSerializableValue());
    }

    public function testUuidCreateNewAndIntegerSerializable(): void
    {
        $uuidVo = (new readonly class('') extends AbstractUuidValueObject {})::class;
        $uuid = $uuidVo::createNew();
        self::assertTrue(Uuid::isValid($uuid->getValue()));

        $intVo = (new readonly class(0) extends AbstractIntegerValueObject {})::class;
        self::assertSame(3, $intVo::create(3)->getSerializableValue());
    }

    public function testDateTimeValueObjectSurfaces(): void
    {
        $createdAt = (new readonly class(new DateTime('@0')) extends AbstractDateTimeValueObject {})::class;
        $created = $createdAt::createEmpty();
        self::assertSame(0, $created->getValue()->getTimestamp());
        self::assertSame('1970-01-01 00:00:00', (string) $created);
        self::assertSame('1970-01-01 00:00:00', $created->getSerializableValue());

        $updatedAt = (new readonly class(null) extends AbstractNullableDateTimeValueObject {})::class;
        $updated = $updatedAt::create(null);
        self::assertTrue($updated->isNull());
        self::assertFalse($updated->isNotNull());
        self::assertSame('', (string) $updated);
        self::assertNull($updated->getSerializableValue());

        $fromString = $updatedAt::createFromString('2024-03-04 05:06:07');
        self::assertFalse($fromString->isNull());
        self::assertSame('2024-03-04 05:06:07', (string) $fromString);
        self::assertNull($updatedAt::createFromString(null)->getValue());

        $now = $createdAt::createNow();
        self::assertInstanceOf(DateTime::class, $now->getValue());
    }

    public function testStringCollectionIteratorAndEquals(): void
    {
        $roles = (new class([]) extends AbstractEnumeratedStringCollectionValueObject {
            protected static function getAvailableValues(): array
            {
                return ['owner', 'viewer', 'producer', 'consumer'];
            }
        })::class;

        $collection = $roles::create(['owner', 'viewer']);
        $values = [];
        foreach ($collection as $key => $role) {
            $values[$key] = $role;
        }
        self::assertSame(['owner', 'viewer'], $values);
        self::assertSame(2, $collection->count());
        self::assertSame('owner,viewer', (string) $collection);
        self::assertSame(['owner', 'viewer'], $collection->getSerializableValue());
        self::assertTrue($collection->equals($roles::create(['owner', 'viewer'])));
        self::assertFalse($collection->equals($roles::create(['owner'])));
    }
}
