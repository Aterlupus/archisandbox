<?php
declare(strict_types=1);

namespace Src\Aci\Domain\UseCase\CreateActor;

use Src\Aci\Domain\Aggregate\Actor\Actor;
use Src\Aci\Domain\Aggregate\Actor\ActorDescription;
use Src\Aci\Domain\Aggregate\Actor\ActorName;
use Src\Aci\Domain\Aggregate\Actor\ActorRoles;
use Src\Aci\Domain\Aggregate\Actor\ActorType;
use Src\Aci\Domain\Aggregate\Actor\ActorUuid;
use Src\Aci\Domain\Repository\ActorRepositoryInterface;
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
