<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\Boolean;

use Src\Shared\Domain\ValueObject\SerializableInterface;
use Src\Shared\Domain\ValueObject\ScalarValueObjectTrait;

abstract readonly class AbstractBooleanValueObject implements SerializableInterface
{
    use ScalarValueObjectTrait,
        BooleanValueObjectTrait;

    public function __construct(
        protected bool $value
    ) {}

    protected static function getEmptyValue(): false
    {
        return false;
    }

    public static function create(bool $bool): static
    {
        return new static($bool);
    }

    public function getValue(): bool
    {
        return $this->value;
    }

    public function getSerializableValue(): bool
    {
        return $this->getValue();
    }
}
