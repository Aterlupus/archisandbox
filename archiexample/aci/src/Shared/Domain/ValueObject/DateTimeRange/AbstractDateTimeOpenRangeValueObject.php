<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\DateTimeRange;

use DateTime;
use Src\Shared\Domain\ValueObject\SerializableInterface;

abstract readonly class AbstractDateTimeOpenRangeValueObject implements SerializableInterface
{
    use DateTimeRangeValueObjectTrait;

    public function __construct(
        private ?DateTime $from,
        private ?DateTime $to,
    ) {}

    public static function create(array $value): static
    {
        return new static(
            null !== $value['from'] ? new DateTime($value['from']) : null,
            null !== $value['to'] ? new DateTime($value['to']) : null,
        );
    }

    public static function createEmpty(): static
    {
        return new static(null, null);
    }

    public static function createFromDateTimes(
        ?DateTime $from,
        ?DateTime $to
    ): static {
        return new static($from, $to);
    }

    public function isInRange(DateTime $dateTime): bool
    {
        if (null !== $this->getFrom() && null !== $this->getTo()) {
            return $this->getFrom() <= $dateTime &&
                   $this->getTo() >= $dateTime;
        } else if (null !== $this->getFrom()) {
            return $this->getFrom() <= $dateTime;
        } else if (null !== $this->getTo()) {
            return $this->getTo() >= $dateTime;
        } else {
            return true;
        }
    }

    public function getFrom(): ?DateTime
    {
        return $this->from;
    }

    public function getTo(): ?DateTime
    {
        return $this->to;
    }
}
