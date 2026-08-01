<?php
declare(strict_types=1);

namespace Src\Actor\Domain\UseCase\FindActorByUuid;

use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class FindActorByUuidUseCase
{
    public function __construct(
        private ActorRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     */
    public function find(ActorUuid $uuid): Actor
    {
        $actor = $this->repository->findByUuid($uuid->getValue());

        if (null === $actor) {
            throw new EntityNotFoundByUuidException(Actor::class, $uuid);
        }

        return $actor;
    }
}
