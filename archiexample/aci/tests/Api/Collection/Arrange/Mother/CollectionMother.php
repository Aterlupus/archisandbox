<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Arrange\Mother;

use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Aggregate\CollectionDescription;
use Src\Collection\Domain\Aggregate\CollectionName;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Item\Domain\Aggregate\Item;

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
