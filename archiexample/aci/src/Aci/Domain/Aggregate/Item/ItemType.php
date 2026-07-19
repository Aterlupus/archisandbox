<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Aggregate\Item;

use Src\Aci\Domain\Data\ItemTypeMap;
use Src\Shared\Domain\ValueObject\String\Enumerated\AbstractEnumeratedStringValueObject;

readonly class ItemType extends AbstractEnumeratedStringValueObject
{
    protected static function getAvailableValues(): array
    {
        return ItemTypeMap::getValues();
    }

    public static function createEmpty(): static
    {
        return new static(ItemTypeMap::getInitialType());
    }
}
