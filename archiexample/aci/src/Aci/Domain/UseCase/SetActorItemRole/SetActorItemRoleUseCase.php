<?php
declare(strict_types=1);

namespace Src\Aci\Domain\UseCase\SetActorItemRole;

use Src\Aci\Domain\Aggregate\Actor\Actor;
use Src\Aci\Domain\Aggregate\Actor\ActorUuid;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRoleActorUuid;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRoleItemUuid;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRoleRole;
use Src\Aci\Domain\Aggregate\ActorItemRole\ActorItemRoleUuid;
use Src\Aci\Domain\Aggregate\Item\Item;
use Src\Aci\Domain\Aggregate\Item\ItemUuid;
use Src\Aci\Domain\Exception\VersionMismatchException;
use Src\Aci\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Aci\Domain\Repository\ActorRepositoryInterface;
use Src\Aci\Domain\Repository\ItemRepositoryInterface;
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
