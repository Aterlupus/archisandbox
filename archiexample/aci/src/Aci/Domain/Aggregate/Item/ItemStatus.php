<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Aggregate\Item;

use Src\Aci\Domain\Data\ItemStatusMap;
use Src\Shared\Domain\ValueObject\String\Enumerated\AbstractEnumeratedStringValueObject;

readonly class ItemStatus extends AbstractEnumeratedStringValueObject
{
    protected static function getAvailableValues(): array
    {
        return ItemStatusMap::getValues();
    }

    public static function createEmpty(): static
    {
        return new static(ItemStatusMap::getInitialStatus());
    }
}
