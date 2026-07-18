<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Aggregate\Item;

use Src\Shared\Domain\ValueObject\Integer\AbstractIntegerValueObject;

readonly class ItemVersion extends AbstractIntegerValueObject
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
