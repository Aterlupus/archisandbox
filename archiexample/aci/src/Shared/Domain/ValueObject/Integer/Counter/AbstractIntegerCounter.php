<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\Integer\Counter;

use Src\Shared\Domain\ValueObject\Integer\AbstractIntegerValueObject;

abstract readonly class AbstractIntegerCounter extends AbstractIntegerValueObject
{
    public function getIncremented(): static
    {
        return new static($this->value + 1);
    }

    public function getDecremented(): static
    {
        return new static($this->value - 1);
    }

    public function getIncreasedTo(int $value): static
    {
        if ($value > $this->value) {
            return new static($value);
        } else {
            return new static($this->value);
        }
    }
}
