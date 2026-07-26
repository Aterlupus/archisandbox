<?php
declare(strict_types=1);

namespace Src\Actor\Domain\UseCase\DeleteActor;

use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Shared\Domain\Exception\ReferentialIntegrityException;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class DeleteActorUseCase
{
    public function __construct(
        private ActorRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     * @throws ReferentialIntegrityException
     */
    public function delete(ActorUuid $uuid, int $version): ActorUuid
    {
        $actor = $this->findActorOrFail($uuid);
        $this->assertVersion($actor, $version);
        $this->assertNoItemRoleAssignments($uuid);

        $this->repository->delete($actor);

        return $uuid;
    }

    /**
     * @throws EntityNotFoundByUuidException
     */
    private function findActorOrFail(ActorUuid $uuid): Actor
    {
        $actor = $this->repository->findByUuid($uuid->getValue());

        if (null === $actor) {
            throw new EntityNotFoundByUuidException(Actor::class, $uuid);
        }

        return $actor;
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

    /**
     * @throws ReferentialIntegrityException
     */
    private function assertNoItemRoleAssignments(ActorUuid $uuid): void
    {
        if ($this->repository->hasItemRoleAssignments($uuid->getValue())) {
            throw new ReferentialIntegrityException(
                'Actor cannot be deleted because it has item-specific role assignments.',
            );
        }
    }
}
