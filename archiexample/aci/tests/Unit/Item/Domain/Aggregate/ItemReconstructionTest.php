<?php

declare(strict_types=1);

namespace App\Tests\Unit\Item\Domain\Aggregate;

use DateTime;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;

final class ItemReconstructionTest extends TestCase
{
    public function testItCreatesFromPrimitives(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $createdAt = new DateTime('2024-01-02 03:04:05');
        $updatedAt = new DateTime('2024-02-03 04:05:06');

        $item = Item::createFromPrimitives(
            11,
            $uuid,
            'Widget',
            'A widget',
            ItemStatusMap::EXISTING,
            ItemTypeMap::VIRTUAL,
            4,
            $createdAt,
            $updatedAt,
        );

        self::assertSame(11, $item->getId()->getValue());
        self::assertSame($uuid, $item->getUuid()->getValue());
        self::assertSame('Widget', $item->getName()->getValue());
        self::assertSame(ItemStatusMap::EXISTING, $item->getStatus()->getValue());
        self::assertSame(4, $item->getVersion()->getValue());
        self::assertNotNull($item->getUpdatedAt()->getValue());
    }

    public function testItCreatesFromArrayOfPrimitivesWithDefaults(): void
    {
        $uuid = Uuid::uuid4()->toString();

        $item = Item::createFromArrayOfPrimitives([
            'id' => 3,
            'uuid' => $uuid,
            'name' => 'Gadget',
            'description' => 'From array',
            'status' => ItemStatusMap::PLANNED,
            'type' => ItemTypeMap::MATERIAL,
            'version' => 1,
            'createdAt' => '2024-05-06 07:08:09',
        ]);

        self::assertSame(3, $item->getId()->getValue());
        self::assertNull($item->getUpdatedAt()->getValue());
        self::assertSame(ItemTypeMap::MATERIAL, $item->getType()->getValue());
    }
}
