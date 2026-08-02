<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine;

use Doctrine\ORM\EntityManagerInterface;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;

readonly class DoctrineActorItemRoleRepository implements ActorItemRoleRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(ActorItemRole $actorItemRole): void
    {
        $this->entityManager->persist($actorItemRole);
        $this->entityManager->flush();
    }

    public function findByActorAndItem(string $actorUuid, string $itemUuid): ?ActorItemRole
    {
        return $this->entityManager->getRepository(ActorItemRole::class)->findOneBy([
            'actorUuid' => $actorUuid,
            'itemUuid' => $itemUuid,
        ]);
    }

    public function delete(ActorItemRole $actorItemRole): void
    {
        $this->entityManager->remove($actorItemRole);
        $this->entityManager->flush();
    }

    public function deleteByActorAndItem(string $actorUuid, string $itemUuid): void
    {
        $assignment = $this->findByActorAndItem($actorUuid, $itemUuid);
        if (null === $assignment) {
            return;
        }

        $this->delete($assignment);
    }
}
