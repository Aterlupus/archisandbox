<?php

declare(strict_types=1);

namespace App\Tests\Api\Shared\Persistence;

use App\Tests\Api\Framework\Persistence\EntityPersisterInterface;
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Repository\ItemRepositoryInterface;

final readonly class AciRepositoryEntityPersister implements EntityPersisterInterface
{
    public function __construct(
        private ItemRepositoryInterface $itemRepository,
        private CollectionRepositoryInterface $collectionRepository,
        private ActorRepositoryInterface $actorRepository,
        private ActorItemRoleRepositoryInterface $actorItemRoleRepository,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function save(object $entity): void
    {
        match (true) {
            $entity instanceof Item => $this->itemRepository->save($entity),
            $entity instanceof Collection => $this->collectionRepository->save($entity),
            $entity instanceof Actor => $this->actorRepository->save($entity),
            $entity instanceof ActorItemRole => $this->actorItemRoleRepository->save($entity),
            default => throw new InvalidArgumentException(sprintf(
                'Unsupported entity class "%s".',
                $entity::class,
            )),
        };

        // Keep Arrange snapshots independent from request-scoped managed instances.
        $this->entityManager->detach($entity);
    }
}
