<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Aggregate\Collection;

use Src\Aci\Domain\Exception\DomainValidationException;
use Src\Shared\Domain\ValueObject\String\Collection\AbstractStringCollectionValueObject;

class CollectionItemUuids extends AbstractStringCollectionValueObject
{
    public function containsUuid(string $itemUuid): bool
    {
        return in_array($itemUuid, $this->getValue(), true);
    }

    public function withAdded(string $itemUuid): static
    {
        if ($this->containsUuid($itemUuid)) {
            throw new DomainValidationException('Item is already a member of the collection.');
        }

        return static::create([...$this->getValue(), $itemUuid]);
    }

    public function withRemoved(string $itemUuid): static
    {
        if (false === $this->containsUuid($itemUuid)) {
            throw new DomainValidationException('Item is not a member of the collection.');
        }

        return static::create(array_values(array_filter(
            $this->getValue(),
            fn(string $uuid): bool => $uuid !== $itemUuid,
        )));
    }
}
