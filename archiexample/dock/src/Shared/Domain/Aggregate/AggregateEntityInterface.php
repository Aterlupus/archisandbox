<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Aggregate;

use Src\Shared\Domain\ValueObject\String\Identifier\AbstractIdentifierValueObject;
use Src\Shared\Domain\ValueObject\String\Uuid\AbstractUuidValueObject;

interface AggregateEntityInterface
{
    public function getId(): AbstractIdentifierValueObject;

    public function getUuid(): AbstractUuidValueObject;
}
