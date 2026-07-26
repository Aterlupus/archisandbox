<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Aggregate;

use Src\Actor\Domain\Data\ActorTypeMap;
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
