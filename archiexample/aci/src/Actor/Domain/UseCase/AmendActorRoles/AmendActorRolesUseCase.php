<?php
declare(strict_types=1);

namespace Src\Actor\Domain\UseCase\AmendActorRoles;

use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorRoles;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class AmendActorRolesUseCase
{
    public function __construct(
        private ActorRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     */
    public function amend(
        ActorUuid $uuid,
        int $version,
        ActorRoles $roles,
    ): Actor {
        $actor = $this->findActorOrFail($uuid);
        $this->assertVersion($actor, $version);

        $updatedActor = $actor->amendRoles($roles);
        $this->repository->save($updatedActor);

        return $updatedActor;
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
}
