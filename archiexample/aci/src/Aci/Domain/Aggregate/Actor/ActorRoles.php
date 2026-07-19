<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Aggregate\Actor;

use Src\Aci\Domain\Data\ActorRoleMap;
use Src\Aci\Domain\Exception\DomainValidationException;
use Src\Shared\Domain\ValueObject\String\Collection\Enumerated\AbstractEnumeratedStringCollectionValueObject;

class ActorRoles extends AbstractEnumeratedStringCollectionValueObject
{
    protected static function getAvailableValues(): array
    {
        return ActorRoleMap::getValues();
    }

    public function __construct(array $value)
    {
        if (count($value) !== count(array_unique($value))) {
            throw new DomainValidationException('Roles must be unique.');
        }

        parent::__construct($value);
    }
}
