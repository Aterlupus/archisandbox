<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Persistence\Doctrine\Type;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\SerializationFailed;
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;
use Doctrine\DBAL\Types\Type;
use JsonException;
use Src\Shared\Domain\ValueObject\String\Collection\AbstractStringCollectionValueObject;

use function is_resource;
use function stream_get_contents;

abstract class AbstractStringCollectionJsonType extends Type
{
    /** @return class-string<AbstractStringCollectionValueObject> */
    abstract protected function getValueObjectClass(): string;

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getJsonTypeDeclarationSQL($column);
    }

    #[\Override]
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): mixed
    {
        $class = $this->getValueObjectClass();

        if (null === $value || '' === $value) {
            return $class::create([]);
        }

        if (is_resource($value)) {
            $value = stream_get_contents($value);
        }

        try {
            $decoded = json_decode((string) $value, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw ValueNotConvertible::new($value, 'json', $e->getMessage(), $e);
        }

        if (!is_array($decoded)) {
            return $class::create([]);
        }

        return $class::create(array_values(array_map(strval(...), $decoded)));
    }

    #[\Override]
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): mixed
    {
        if ($value instanceof AbstractStringCollectionValueObject) {
            $value = $value->getValue();
        }

        if (null === $value) {
            $value = [];
        }

        try {
            return json_encode(array_values($value), JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw SerializationFailed::new($value, 'json', $e->getMessage(), $e);
        }
    }
}
