<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\DateTime;

use DateTime;
use Src\Shared\Domain\Data\SystemSettingsMap;
use Src\Shared\Domain\ValueObject\NullableValueObjectTrait;
use Src\Shared\Domain\ValueObject\SerializableInterface;
use Src\Shared\Domain\ValueObject\ScalarValueObjectTrait;

abstract readonly class AbstractNullableDateTimeValueObject implements SerializableInterface, \Stringable
{
    use ScalarValueObjectTrait,
        NullableValueObjectTrait,
        DateTimeValueObjectTrait;

    public function __construct(
        private ?DateTime $value
    ) {}

    public static function create(?DateTime $dateTime): static
    {
        return new static($dateTime);
    }

    public function getValue(): ?DateTime
    {
        return $this->value;
    }

    public function getSerializableValue(): ?string
    {
        return null !== $this->value ? (string) $this : null;
    }

    public function __toString(): string
    {
        return null !== $this->value ? $this->getValue()->format(SystemSettingsMap::DATETIME_FORMAT) : '';
    }
}
