<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\DateTimeRange;

use DateTime;
use Src\Shared\Domain\Data\SystemSettingsMap;

trait DateTimeRangeValueObjectTrait
{
    public function equals(self $dateTimeRangeVO): bool
    {
        return
            get_class($this) === get_class($dateTimeRangeVO) &&
            $this->getFrom()?->format('c') === $dateTimeRangeVO->getFrom()?->format('c') &&
            $this->getTo()?->format('c') === $dateTimeRangeVO->getTo()?->format('c');
    }

    public function isOutsideOfRange(DateTime $dateTime): bool
    {
        return false === $this->isInRange($dateTime);
    }

    public function isNowInRange(): bool
    {
        return $this->isInRange(new DateTime());
    }

    public function isNowOutsideOfRange(): bool
    {
        return $this->isOutsideOfRange(new DateTime());
    }

    public function getValue(): array
    {
        return [
            'from' => $this->getFrom()?->format(SystemSettingsMap::DATETIME_FORMAT),
            'to' => $this->getTo()?->format(SystemSettingsMap::DATETIME_FORMAT),
        ];
    }

    public function getSerializableValue(): array
    {
        return $this->getValue();
    }
}
