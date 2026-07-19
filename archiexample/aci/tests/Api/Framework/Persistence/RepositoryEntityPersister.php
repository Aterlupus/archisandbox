<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Persistence;

use InvalidArgumentException;
use Src\Aci\Domain\Aggregate\Actor\Actor;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Aci\Domain\Aggregate\Collection\Collection;
use Src\Aci\Domain\Aggregate\Item\Item;
use Src\Aci\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Aci\Domain\Repository\ActorRepositoryInterface;
use Src\Aci\Domain\Repository\CollectionRepositoryInterface;
use Src\Aci\Domain\Repository\ItemRepositoryInterface;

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
