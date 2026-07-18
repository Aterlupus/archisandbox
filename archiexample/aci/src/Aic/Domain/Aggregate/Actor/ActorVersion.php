<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Aggregate\Actor;

use Src\Shared\Domain\ValueObject\Integer\AbstractIntegerValueObject;

readonly class ActorVersion extends AbstractIntegerValueObject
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
