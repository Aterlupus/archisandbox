<?php
declare(strict_types=1);

namespace Src\Actor\Domain\UseCase\SetActorItemRole;

use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleActorUuid;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleItemUuid;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleRole;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleUuid;
use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Item\Domain\Repository\ItemRepositoryInterface;
use Src\Shared\Domain\UuidGenerator;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class SetActorItemRoleUseCase
{
    public function __construct(
        private ActorRepositoryInterface $actorRepository,
        private ItemRepositoryInterface $itemRepository,
        private ActorItemRoleRepositoryInterface $actorItemRoleRepository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     */
    public function set(
        ActorUuid $actorUuid,
        int $version,
        ItemUuid $itemUuid,
        ActorItemRoleRole $role,
    ): ActorItemRole {
        $actor = $this->findActorOrFail($actorUuid);
        $this->assertVersion($actor, $version);
        $this->assertItemExists($itemUuid);

        $existingAssignment = $this->actorItemRoleRepository->findByActorAndItem(
            $actorUuid->getValue(),
            $itemUuid->getValue(),
        );

        $actorItemRole = null !== $existingAssignment
            ? $existingAssignment->update($role)
            : ActorItemRole::create(
                ActorItemRoleUuid::create(UuidGenerator::generate()),
                ActorItemRoleActorUuid::create($actorUuid->getValue()),
                ActorItemRoleItemUuid::create($itemUuid->getValue()),
                $role,
            );

        $this->actorItemRoleRepository->save($actorItemRole);

        $updatedActor = $actor->bumpVersion();
        $this->actorRepository->save($updatedActor);

        return $actorItemRole;
    }

    /**
     * @throws EntityNotFoundByUuidException
     */
    private function findActorOrFail(ActorUuid $uuid): Actor
    {
        $actor = $this->actorRepository->findByUuid($uuid->getValue());

        if (null === $actor) {
            throw new EntityNotFoundByUuidException(Actor::class, $uuid);
        }

        return $actor;
    }

    /**
     * @throws EntityNotFoundByUuidException
     */
    private function assertItemExists(ItemUuid $itemUuid): void
    {
        if (false === $this->itemRepository->existsByUuid($itemUuid->getValue())) {
            throw new EntityNotFoundByUuidException(Item::class, $itemUuid);
        }
    }

    /**
     * @throws VersionMismatchException
     */
    private function assertVersion(Actor $actor, int $expectedVersion): void
    {
        if ($actor->getVersion()->getValue() !== $expectedVersion) {
            throw new VersionMismatchException(
                Actor::class,
                $expectedVersion,
                $actor->getVersion()->getValue(),
            );
        }
    }
}
