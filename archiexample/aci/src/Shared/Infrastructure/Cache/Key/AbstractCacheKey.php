<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Key;

use JsonSerializable;
use Src\Core\Imploder;
use Src\Shared\Domain\Aggregate\ConstructorJsonSerializerTrait;

abstract readonly class AbstractCacheKey implements CacheKeyInterface, JsonSerializable
{
    use ConstructorJsonSerializerTrait;

    abstract protected static function getCacheName(): string;

    private function getAsString(): string
    {
        return Imploder::underscore(
            array_merge(
                [static::getCacheName()],
                $this->jsonSerialize()
            )
        );
    }

    public function jsonSerialize(): array
    {
        return $this->jsonSerializeConstructorProperties();
    }

    public function __toString(): string
    {
        return $this->getAsString();
    }
}
