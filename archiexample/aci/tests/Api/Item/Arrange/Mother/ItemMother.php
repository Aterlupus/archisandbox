<?php

declare(strict_types=1);

namespace App\Tests\Api\Item\Arrange\Mother;

use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Aggregate\ItemDescription;
use Src\Item\Domain\Aggregate\ItemName;
use Src\Item\Domain\Aggregate\ItemStatus;
use Src\Item\Domain\Aggregate\ItemType;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;

final class ItemMother extends AbstractMother
{
    public static function create(
        string $name = 'Test Item',
        string $description = 'Test item description',
        string $status = ItemStatusMap::PLANNED,
        string $type = ItemTypeMap::MATERIAL,
    ): Item {
        $item = Item::create(
            ItemUuid::createNew(),
            ItemName::create($name),
            ItemDescription::create($description),
            ItemStatus::create($status),
            ItemType::create($type),
        );

        self::save($item);

        return $item;
    }
}
