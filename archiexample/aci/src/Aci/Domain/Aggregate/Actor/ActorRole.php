<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Aggregate\Actor;

use Src\Aci\Domain\Data\ActorRoleMap;
use Src\Shared\Domain\ValueObject\String\Enumerated\AbstractEnumeratedStringValueObject;

readonly class ActorRole extends AbstractEnumeratedStringValueObject
{
    protected static function getAvailableValues(): array
    {
        return ActorRoleMap::getValues();
    }
}
