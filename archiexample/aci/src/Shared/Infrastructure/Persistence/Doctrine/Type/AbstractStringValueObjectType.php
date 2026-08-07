<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Persistence\Doctrine\Type;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use Src\Shared\Domain\ValueObject\String\AbstractStringValueObject;

abstract class AbstractStringValueObjectType extends Type
{
    /** @return class-string<AbstractStringValueObject> */
    abstract protected function getValueObjectClass(): string;

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getStringTypeDeclarationSQL($column);
    }

    #[\Override]
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): mixed
    {
        if (null === $value) {
            return null;
        }

        $class = $this->getValueObjectClass();

        return $class::create((string) $value);
    }

    #[\Override]
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): mixed
    {
        if (null === $value) {
            return null;
        }

        if (is_string($value)) {
            return $value;
        }

        if ($value instanceof AbstractStringValueObject) {
            return $value->getValue();
        }

        return (string) $value;
    }
}
