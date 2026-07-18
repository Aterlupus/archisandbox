<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\DateTime\Collection;

use Countable;
use DateTime;
use Src\Core\DateTimeParser;
use Src\Shared\Domain\Data\SystemSettingsMap;
use Src\Shared\Domain\ValueObject\CollectionValueObjectTrait;
use Src\Shared\Domain\ValueObject\SerializableInterface;

abstract readonly class AbstractDateTimeCollectionValueObject implements SerializableInterface, Countable
{
    use CollectionValueObjectTrait;

    private array $value;

    public function __construct(array $value)
    {
        DateTimeParser::assertAreDateTimes($value);
        $this->value = array_values($value);
    }

    protected static function getEmptyValue(): array
    {
        return [];
    }

    public static function create(array $value): self
    {
        return new static($value);
    }

    public function getValue(): array
    {
        return $this->value;
    }

    public function getSerializableValue(): array
    {
        return array_map(
            fn(DateTime $dateTime) => $dateTime->format(SystemSettingsMap::DATETIME_FORMAT),
            $this->getValue()
        );
    }
}
