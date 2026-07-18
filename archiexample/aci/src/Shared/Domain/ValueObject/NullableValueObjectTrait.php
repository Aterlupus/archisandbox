<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject;

trait NullableValueObjectTrait
{
    abstract public function getValue(): mixed;

    protected static function getEmptyValue(): null
    {
        return null;
    }

    public function isNull(): bool
    {
        return null === $this->getValue();
    }

    public function isNotNull(): bool
    {
        return false === $this->isNull();
    }
}
