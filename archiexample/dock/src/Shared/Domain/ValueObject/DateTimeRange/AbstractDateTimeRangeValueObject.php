<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\DateTimeRange;

use DateTime;
use Src\Shared\Domain\ValueObject\SerializableInterface;

abstract readonly class AbstractDateTimeRangeValueObject implements SerializableInterface
{
    use DateTimeRangeValueObjectTrait;

    public function __construct(
        private DateTime $from,
        private DateTime $to,
    ) {}

    public static function create(array $value): static
    {
        return new static(
            new DateTime($value['from']),
            new DateTime($value['to']),
        );
    }

    public static function createFromDateTimes(
        DateTime $from,
        DateTime $to
    ): static {
        return new static($from, $to);
    }

    public function isInRange(DateTime $dateTime): bool
    {
        return
            $this->getFrom() <= $dateTime &&
            $this->getTo() >= $dateTime;
    }

    public function getFrom(): DateTime
    {
        return $this->from;
    }

    public function getTo(): DateTime
    {
        return $this->to;
    }
}
