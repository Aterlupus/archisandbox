<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine;

use Doctrine\ORM\EntityManagerInterface;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;

readonly class DoctrineActorRepository implements ActorRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Actor $actor): void
    {
        $this->entityManager->persist($actor);
        $this->entityManager->flush();
    }

    public function findByUuid(string $uuid): ?Actor
    {
        return $this->entityManager->getRepository(Actor::class)->findOneBy(['uuid' => $uuid]);
    }

    public function delete(Actor $actor): void
    {
        $this->entityManager->remove($actor);
        $this->entityManager->flush();
    }

    public function existsByUuid(string $uuid): bool
    {
        return null !== $this->findByUuid($uuid);
    }

    public function hasItemRoleAssignments(string $actorUuid): bool
    {
        $count = (int) $this->entityManager->createQueryBuilder()
            ->select('COUNT(air.id)')
            ->from(ActorItemRole::class, 'air')
            ->where('air.actorUuid = :actorUuid')
            ->setParameter('actorUuid', $actorUuid)
            ->getQuery()
            ->getSingleScalarResult();

        return $count > 0;
    }
}
