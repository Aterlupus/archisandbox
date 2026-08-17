<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\Date;

use DateTime;
use Src\Shared\Domain\Data\SystemSettingsMap;
use Src\Shared\Domain\ValueObject\NullableValueObjectTrait;
use Src\Shared\Domain\ValueObject\SerializableInterface;
use Src\Shared\Domain\ValueObject\ScalarValueObjectTrait;
use Webmozart\Assert\Assert;

abstract readonly class AbstractNullableDateValueObject implements SerializableInterface, \Stringable
{
    use ScalarValueObjectTrait,
        NullableValueObjectTrait;

    public function __construct(
        private ?int $year,
        private ?int $month,
        private ?int $day,
    ) {
        if (null === $year) {
            Assert::null($month);
            Assert::null($day);
        } else {
            Assert::notNull($month);
            Assert::notNull($day);
        }
    }

    public static function create(?DateTime $dateTime): static
    {
        if (null === $dateTime) {
            return new static(
                null,
                null,
                null
            );
        } else {
            return new static(
                (int) $dateTime->format('Y'),
                (int) $dateTime->format('m'),
                (int) $dateTime->format('d'),
            );
        }
    }

    public function isEmpty(): bool
    {
        return null === $this->year;
    }

    public function getValue(): ?DateTime
    {
        if ($this->isNotEmpty()) {
            $dateTime = new DateTime();
            $dateTime->setDate($this->year, $this->month, $this->day);
            $dateTime->setTime(0, 0);

            return $dateTime;
        } else {
            return null;
        }
    }

    public function getSerializableValue(): ?string
    {
        return $this->getValue()?->format(SystemSettingsMap::DATE_FORMAT);
    }

    public function __toString(): string
    {
        return $this->isNotEmpty() ? $this->getValue()->format(SystemSettingsMap::DATE_FORMAT) : '';
    }
}
