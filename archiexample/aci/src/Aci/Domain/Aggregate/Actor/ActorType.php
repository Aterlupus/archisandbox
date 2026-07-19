<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Aggregate\Actor;

use Src\Aci\Domain\Data\ActorTypeMap;
use Src\Shared\Domain\ValueObject\String\Enumerated\AbstractEnumeratedStringValueObject;

readonly class ActorType extends AbstractEnumeratedStringValueObject
{
    protected static function getAvailableValues(): array
    {
        return ActorTypeMap::getValues();
    }

    public static function createEmpty(): static
    {
        return new static(ActorTypeMap::getInitialType());
    }
}
