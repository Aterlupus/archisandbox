<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Aggregate\Item;

use Src\Aic\Domain\Data\ItemTypeMap;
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
