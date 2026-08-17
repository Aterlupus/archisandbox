<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Persistence\Doctrine\Type;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use Src\Shared\Domain\ValueObject\Integer\AbstractIntegerValueObject;

abstract class AbstractIntegerValueObjectType extends Type
{
    /** @return class-string<AbstractIntegerValueObject> */
    abstract protected function getValueObjectClass(): string;

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getIntegerTypeDeclarationSQL($column);
    }

    #[\Override]
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): mixed
    {
        if (null === $value) {
            return null;
        }

        $class = $this->getValueObjectClass();

        return $class::create((int) $value);
    }

    #[\Override]
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): mixed
    {
        if (null === $value) {
            return null;
        }

        if (is_int($value)) {
            return 0 === $value ? null : $value;
        }

        if ($value instanceof AbstractIntegerValueObject) {
            $int = $value->getValue();

            return 0 === $int ? null : $int;
        }

        $int = (int) $value;

        return 0 === $int ? null : $int;
    }

    #[\Override]
    public function getBindingType(): ParameterType
    {
        return ParameterType::INTEGER;
    }
}
