<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Persistence;

use InvalidArgumentException;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Item\Domain\Aggregate\Item;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Item\Domain\Repository\ItemRepositoryInterface;

final readonly class RepositoryEntityPersister implements EntityPersisterInterface
{
    public function __construct(
        private ItemRepositoryInterface $itemRepository,
        private CollectionRepositoryInterface $collectionRepository,
        private ActorRepositoryInterface $actorRepository,
        private ActorItemRoleRepositoryInterface $actorItemRoleRepository,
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
    }
}
