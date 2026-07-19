<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Arrange\Mother;

use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use Src\Aci\Domain\Aggregate\Collection\Collection;
use Src\Aci\Domain\Aggregate\Collection\CollectionDescription;
use Src\Aci\Domain\Aggregate\Collection\CollectionName;
use Src\Aci\Domain\Aggregate\Collection\CollectionUuid;
use Src\Aci\Domain\Aggregate\Item\Item;

final class CollectionMother extends AbstractMother
{
    /**
     * @param Item[] $items
     */
    public static function create(
        string $name = 'Test Collection',
        string $description = 'Test collection description',
        array $items = [],
    ): Collection {
        $collection = Collection::create(
            CollectionUuid::createNew(),
            CollectionName::create($name),
            CollectionDescription::create($description),
        );

        foreach ($items as $item) {
            $collection = $collection->addItem($item->getUuid()->getValue());
        }

        self::save($collection);

        return $collection;
    }
}
