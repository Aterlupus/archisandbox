<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Aggregate;

use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Shared\Domain\ValueObject\String\Enumerated\AbstractEnumeratedStringValueObject;

readonly class ActorRole extends AbstractEnumeratedStringValueObject
{
    protected static function getAvailableValues(): array
    {
        return ActorRoleMap::getValues();
    }
}
