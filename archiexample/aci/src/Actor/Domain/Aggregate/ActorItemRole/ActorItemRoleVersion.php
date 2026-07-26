<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Aggregate\ActorItemRole;

use Src\Shared\Domain\ValueObject\Integer\AbstractIntegerValueObject;

readonly class ActorItemRoleVersion extends AbstractIntegerValueObject
{
    public static function createInitial(): static
    {
        return new static(1);
    }

    public function increment(): static
    {
        return new static($this->getValue() + 1);
    }
}
