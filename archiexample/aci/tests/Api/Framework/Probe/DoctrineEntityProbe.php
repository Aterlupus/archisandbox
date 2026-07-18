<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Probe;

use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineEntityProbe implements EntityProbeInterface
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function refresh(): void
    {
        $this->entityManager->clear();
    }

    public function findBy(string $entityClass, array $criteria = []): array
    {
        return $this->entityManager
            ->getRepository($entityClass)
            ->findBy($criteria);
    }

    public function count(string $entityClass, array $criteria = []): int
    {
        return $this->entityManager
            ->getRepository($entityClass)
            ->count($criteria);
    }

    public function findOneByUuid(string $entityClass, string $uuid): ?object
    {
        return $this->entityManager
            ->getRepository($entityClass)
            ->findOneBy(['uuid' => $uuid]);
    }
}
