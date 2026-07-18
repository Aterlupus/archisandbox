<?php
declare(strict_types=1);

namespace Src\Aic\Domain\UseCase\CreateActor;

use Src\Aic\Domain\Aggregate\Actor\Actor;
use Src\Aic\Domain\Aggregate\Actor\ActorDescription;
use Src\Aic\Domain\Aggregate\Actor\ActorName;
use Src\Aic\Domain\Aggregate\Actor\ActorRoles;
use Src\Aic\Domain\Aggregate\Actor\ActorType;
use Src\Aic\Domain\Aggregate\Actor\ActorUuid;
use Src\Aic\Domain\Repository\ActorRepositoryInterface;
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
