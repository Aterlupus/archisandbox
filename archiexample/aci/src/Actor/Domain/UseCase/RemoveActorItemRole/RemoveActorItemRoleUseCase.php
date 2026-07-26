<?php
declare(strict_types=1);

namespace Src\Actor\Domain\UseCase\RemoveActorItemRole;

use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Shared\Domain\Exception\DomainValidationException;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class RemoveActorItemRoleUseCase
{
    public function __construct(
        private ActorRepositoryInterface $actorRepository,
        private ActorItemRoleRepositoryInterface $actorItemRoleRepository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     * @throws DomainValidationException
     */
    public function remove(
        ActorUuid $actorUuid,
        int $version,
        ItemUuid $itemUuid,
    ): array {
        $actor = $this->findActorOrFail($actorUuid);
        $this->assertVersion($actor, $version);
        $this->assertAssignmentExists($actorUuid, $itemUuid);

        $this->actorItemRoleRepository->deleteByActorAndItem(
            $actorUuid->getValue(),
            $itemUuid->getValue(),
        );

        $updatedActor = $actor->bumpVersion();
        $this->actorRepository->save($updatedActor);

        return [
            'actorUuid' => $actorUuid->getValue(),
            'itemUuid' => $itemUuid->getValue(),
        ];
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
     * @throws DomainValidationException
     */
    private function assertAssignmentExists(ActorUuid $actorUuid, ItemUuid $itemUuid): void
    {
        $assignment = $this->actorItemRoleRepository->findByActorAndItem(
            $actorUuid->getValue(),
            $itemUuid->getValue(),
        );

        if (null === $assignment) {
            throw new DomainValidationException(
                'Actor does not have a role assignment for the specified item.',
            );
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
