<?php
declare(strict_types=1);

namespace Src\Aic\Domain\UseCase\UpdateActor;

use Src\Aic\Domain\Aggregate\Actor\Actor;
use Src\Aic\Domain\Aggregate\Actor\ActorDescription;
use Src\Aic\Domain\Aggregate\Actor\ActorName;
use Src\Aic\Domain\Aggregate\Actor\ActorRoles;
use Src\Aic\Domain\Aggregate\Actor\ActorType;
use Src\Aic\Domain\Aggregate\Actor\ActorUuid;
use Src\Aic\Domain\Exception\VersionMismatchException;
use Src\Aic\Domain\Repository\ActorRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class UpdateActorUseCase
{
    public function __construct(
        private ActorRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     */
    public function update(
        ActorUuid $uuid,
        int $version,
        ActorName $name,
        ActorDescription $description,
        ActorType $type,
        ActorRoles $roles,
    ): Actor {
        $actor = $this->findActorOrFail($uuid);
        $this->assertVersion($actor, $version);

        $updatedActor = $actor->update($name, $description, $type, $roles);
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
