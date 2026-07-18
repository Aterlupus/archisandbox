<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Repository\Cache;

use Src\Shared\Infrastructure\Cache\Key\AbstractCacheKey;

readonly class RepositoryModelCacheKey extends AbstractCacheKey
{
    protected static function getCacheName(): string
    {
        return 'repository';
    }

    public function __construct(
        private string $modelClass,
        private string $identifierName,
        private string|int $identifierValue,
    ) {}

    public function getModelClass(): string
    {
        return $this->modelClass;
    }

    public function getIdentifierName(): string
    {
        return $this->identifierName;
    }

    public function getIdentifierValue(): string|int
    {
        return $this->identifierValue;
    }
}
