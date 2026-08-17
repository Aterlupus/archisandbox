<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\Integer;

trait IntegerValueObjectTrait
{
    abstract public function getValue(): ?int;

    public function __toString(): string
    {
        return (string) $this->getValue();
    }
}
