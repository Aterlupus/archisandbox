<?php

declare(strict_types=1);

namespace App\Tests\Unit\Collection\Domain\Aggregate;

use DateTime;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Src\Collection\Domain\Aggregate\Collection;

final class CollectionReconstructionTest extends TestCase
{
    public function testItCreatesFromPrimitives(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $itemUuid = Uuid::uuid4()->toString();
        $createdAt = new DateTime('2024-01-02 03:04:05');
        $updatedAt = new DateTime('2024-02-03 04:05:06');

        $collection = Collection::createFromPrimitives(
            9,
            $uuid,
            'Shelf',
            'A shelf',
            [$itemUuid],
            2,
            $createdAt,
            $updatedAt,
        );

        self::assertSame(9, $collection->getId()->getValue());
        self::assertSame($uuid, $collection->getUuid()->getValue());
        self::assertSame([$itemUuid], $collection->getItemUuids()->getValue());
        self::assertSame(2, $collection->getVersion()->getValue());
        self::assertNotNull($collection->getUpdatedAt()->getValue());
    }

    public function testItCreatesFromArrayOfPrimitivesWithDefaults(): void
    {
        $uuid = Uuid::uuid4()->toString();

        $collection = Collection::createFromArrayOfPrimitives([
            'id' => 5,
            'uuid' => $uuid,
            'name' => 'Box',
            'description' => 'From array',
            'version' => 1,
            'createdAt' => '2024-05-06 07:08:09',
        ]);

        self::assertSame(5, $collection->getId()->getValue());
        self::assertSame([], $collection->getItemUuids()->getValue());
        self::assertNull($collection->getUpdatedAt()->getValue());
    }
}
