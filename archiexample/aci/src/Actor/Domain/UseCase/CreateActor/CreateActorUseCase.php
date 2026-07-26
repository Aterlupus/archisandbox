<?php
declare(strict_types=1);

namespace Src\Actor\Domain\UseCase\CreateActor;

use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorDescription;
use Src\Actor\Domain\Aggregate\ActorName;
use Src\Actor\Domain\Aggregate\ActorRoles;
use Src\Actor\Domain\Aggregate\ActorType;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Shared\Domain\UuidGenerator;

readonly class CreateActorUseCase
{
    public function __construct(
        private ActorRepositoryInterface $repository,
    ) {}

    public function create(
        ActorName $name,
        ActorDescription $description,
        ActorType $type,
        ActorRoles $roles,
    ): Actor {
        $actor = Actor::create(
            ActorUuid::create(UuidGenerator::generate()),
            $name,
            $description,
            $type,
            $roles,
        );

        $this->repository->save($actor);

        return $actor;
    }
}
