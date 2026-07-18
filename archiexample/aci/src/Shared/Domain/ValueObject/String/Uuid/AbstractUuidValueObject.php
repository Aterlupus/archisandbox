<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\String\Uuid;

use Src\Shared\Domain\UuidGenerator;
use Src\Shared\Domain\ValueObject\String\AbstractStringValueObject;

abstract readonly class AbstractUuidValueObject extends AbstractStringValueObject
{
    public static function createNew(): static
    {
        return new static(UuidGenerator::generate());
    }
}
