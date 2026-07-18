<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\Integer;

use Src\Shared\Domain\ValueObject\NullableValueObjectTrait;
use Src\Shared\Domain\ValueObject\SerializableInterface;
use Src\Shared\Domain\ValueObject\ScalarValueObjectTrait;

abstract readonly class AbstractNullableIntegerValueObject implements SerializableInterface
{
    use ScalarValueObjectTrait,
        NullableValueObjectTrait,
        IntegerValueObjectTrait;

    public function __construct(
        protected ?int $value
    ) {}

    public static function create(?int $int): static
    {
        return new static($int);
    }

    public function getValue(): ?int
    {
        return $this->value;
    }

    public function getSerializableValue(): ?int
    {
        return $this->getValue();
    }
}
