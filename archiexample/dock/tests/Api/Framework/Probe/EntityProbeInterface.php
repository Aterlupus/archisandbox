<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Probe;

interface EntityProbeInterface
{
    public function refresh(): void;

    /**
     * @return array<int, object>
     */
    public function findBy(string $entityClass, array $criteria = []): array;

    public function count(string $entityClass, array $criteria = []): int;

    public function findOneByUuid(string $entityClass, string $uuid): ?object;
}
