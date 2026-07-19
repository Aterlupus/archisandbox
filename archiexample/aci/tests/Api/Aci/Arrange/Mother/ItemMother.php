<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Arrange\Mother;

use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use Src\Aci\Domain\Aggregate\Item\Item;
use Src\Aci\Domain\Aggregate\Item\ItemDescription;
use Src\Aci\Domain\Aggregate\Item\ItemName;
use Src\Aci\Domain\Aggregate\Item\ItemStatus;
use Src\Aci\Domain\Aggregate\Item\ItemType;
use Src\Aci\Domain\Aggregate\Item\ItemUuid;
use Src\Aci\Domain\Data\ItemStatusMap;
use Src\Aci\Domain\Data\ItemTypeMap;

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
