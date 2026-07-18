<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Probe;

use Illuminate\Database\Eloquent\Model;

final readonly class EloquentEntityProbe implements EntityProbeInterface
{
    public function refresh(): void
    {
        Model::clearBootedModels();
    }

    public function findBy(string $entityClass, array $criteria = []): array
    {
        /** @var class-string<Model> $entityClass */
        return $entityClass::query()
            ->where($criteria)
            ->get()
            ->all();
    }

    public function count(string $entityClass, array $criteria = []): int
    {
        /** @var class-string<Model> $entityClass */
        return $entityClass::query()
            ->where($criteria)
            ->count();
    }

    public function findOneByUuid(string $entityClass, string $uuid): ?object
    {
        /** @var class-string<Model> $entityClass */
        return $entityClass::query()
            ->where('uuid', $uuid)
            ->first();
    }
}
