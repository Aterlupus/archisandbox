<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert;

use App\Tests\Api\Framework\Probe\EntityProbeInterface;
use PHPUnit\Framework\Assert;

final readonly class EntityStoreAssert
{
    public function __construct(private EntityProbeInterface $entityProbe)
    {
    }

    public function assertCount(string $entityClass, int $expectedCount, array $criteria = []): void
    {
        $this->entityProbe->refresh();
        Assert::assertSame($expectedCount, $this->entityProbe->count($entityClass, $criteria));
    }

    public function findOneByUuid(string $entityClass, string $uuid): ?object
    {
        $this->entityProbe->refresh();
        return $this->entityProbe->findOneByUuid($entityClass, $uuid);
    }

    /**
     * @return array<int, object>
     */
    public function findBy(string $entityClass, array $criteria = []): array
    {
        $this->entityProbe->refresh();
        return $this->entityProbe->findBy($entityClass, $criteria);
    }

    public function findOneBy(string $entityClass, array $criteria = []): ?object
    {
        $results = $this->findBy($entityClass, $criteria);

        return $results[0] ?? null;
    }
}
