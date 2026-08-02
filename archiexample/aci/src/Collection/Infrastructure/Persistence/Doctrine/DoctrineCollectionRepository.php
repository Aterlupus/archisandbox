<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Persistence\Doctrine;

use Doctrine\ORM\EntityManagerInterface;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;

readonly class DoctrineCollectionRepository implements CollectionRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Collection $collection): void
    {
        $this->entityManager->persist($collection);
        $this->entityManager->flush();
    }

    public function findByUuid(string $uuid): ?Collection
    {
        return $this->entityManager->getRepository(Collection::class)->findOneBy(['uuid' => $uuid]);
    }

    public function delete(Collection $collection): void
    {
        $this->entityManager->remove($collection);
        $this->entityManager->flush();
    }

    public function existsByUuid(string $uuid): bool
    {
        return null !== $this->findByUuid($uuid);
    }
}
