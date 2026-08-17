<?php
declare(strict_types=1);

namespace Src\Core\Json;

use JsonException;
use JsonSerializable;
use Webmozart\Assert\Assert;

class JsonParser
{
    /**
     * @throws JsonException
     */
    public static function encode(mixed $value): string
    {
        return json_encode($value, flags: JSON_THROW_ON_ERROR);
    }

    /**
     * @throws JsonException
     */
    public static function decode(string $json): mixed
    {
        return json_decode($json, true, flags: JSON_THROW_ON_ERROR);
    }

    public static function serialize(array|JsonSerializable $jsonSerializable): array
    {
        if ($jsonSerializable instanceof JsonSerializable) {
            return $jsonSerializable->jsonSerialize();
        } else {
            return self::serializeMany($jsonSerializable);
        }
    }

    /**
     * @param JsonSerializable[] $jsonSerializables
     */
    public static function serializeMany(array $jsonSerializables): array
    {
        return array_map(
            fn(JsonSerializable $jsonSerializable) => $jsonSerializable->jsonSerialize(),
            $jsonSerializables
        );
    }

    //TODO: move?
    public static function assertInstanceOf(array|object $value, string $className): void
    {
        if (is_array($value)) {
            foreach ($value as $valueItem) {
                Assert::isInstanceOf($valueItem, $className);
            }
        } else {
            Assert::isInstanceOf($value, $className);
        }
    }
}
