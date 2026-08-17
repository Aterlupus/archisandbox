<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Persistence\Doctrine\Type;

use DateTime;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\InvalidFormat;
use Doctrine\DBAL\Types\Type;
use Exception;
use Src\Shared\Domain\ValueObject\DateTime\AbstractDateTimeValueObject;

abstract class AbstractDateTimeValueObjectType extends Type
{
    /** @return class-string<AbstractDateTimeValueObject> */
    abstract protected function getValueObjectClass(): string;

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getDateTimeTypeDeclarationSQL($column);
    }

    #[\Override]
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): mixed
    {
        if (null === $value) {
            return null;
        }

        $dateTime = $this->toDateTime($value, $platform);
        $class = $this->getValueObjectClass();

        return $class::create($dateTime);
    }

    #[\Override]
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): mixed
    {
        if (null === $value) {
            return null;
        }

        if ($value instanceof AbstractDateTimeValueObject) {
            $value = $value->getValue();
        }

        if ($value instanceof DateTime) {
            return $value->format($platform->getDateTimeFormatString());
        }

        return (string) $value;
    }

    private function toDateTime(mixed $value, AbstractPlatform $platform): DateTime
    {
        if ($value instanceof DateTime) {
            return $value;
        }

        $dateTime = DateTime::createFromFormat($platform->getDateTimeFormatString(), (string) $value);
        if (false !== $dateTime) {
            return $dateTime;
        }

        try {
            return new DateTime((string) $value);
        } catch (Exception $e) {
            throw InvalidFormat::new(
                (string) $value,
                static::class,
                $platform->getDateTimeFormatString(),
                $e,
            );
        }
    }
}
