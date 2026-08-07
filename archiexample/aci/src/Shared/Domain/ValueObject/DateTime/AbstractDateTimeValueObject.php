<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\DateTime;

use DateTime;
use Src\Shared\Domain\Data\SystemSettingsMap;
use Src\Shared\Domain\ValueObject\SerializableInterface;
use Src\Shared\Domain\ValueObject\ScalarValueObjectTrait;

abstract readonly class AbstractDateTimeValueObject implements SerializableInterface, \Stringable
{
    use ScalarValueObjectTrait,
        DateTimeValueObjectTrait;

    public function __construct(
        private DateTime $value
    ) {}

    protected static function getEmptyValue(): DateTime
    {
        return new DateTime()->setTimestamp(0);
    }

    public static function create(DateTime $dateTime): static
    {
        return new static($dateTime);
    }

    public function getValue(): DateTime
    {
        return $this->value;
    }

    public function getSerializableValue(): string
    {
        return (string) $this;
    }

    public function __toString(): string
    {
        return $this->getValue()->format(SystemSettingsMap::DATETIME_FORMAT);
    }
}
