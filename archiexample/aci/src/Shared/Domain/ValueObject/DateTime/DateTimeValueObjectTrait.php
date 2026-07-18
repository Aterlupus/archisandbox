<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\DateTime;

use DateTime;

trait DateTimeValueObjectTrait
{
    public static function createFromString(?string $dateTimeString): static
    {
        if (null !== $dateTimeString) {
            return self::create(new DateTime($dateTimeString));
        } else {
            return self::create(null);
        }
    }

    public static function createNow(): static
    {
        return new static(new DateTime());
    }
}
