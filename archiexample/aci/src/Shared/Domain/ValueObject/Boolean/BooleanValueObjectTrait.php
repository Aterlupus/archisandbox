<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\Boolean;

use Src\Core\ValueParser;

trait BooleanValueObjectTrait
{
    public function isTrue(): bool
    {
        return true === $this->getValue();
    }

    public function isFalse(): bool
    {
        return false === $this->getValue();
    }

    public function __toString(): string
    {
        if (null !== $this->getValue()) {
            return ValueParser::serializeValue($this->getValue());
        } else {
            return '';
        }
    }
}
