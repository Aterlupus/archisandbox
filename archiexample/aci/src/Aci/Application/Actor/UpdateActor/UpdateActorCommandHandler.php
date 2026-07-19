<?php
declare(strict_types=1);

namespace Src\Aci\Application\Actor\UpdateActor;

use Src\Aci\Application\Response\ActorResponse;
use Src\Aci\Domain\Aggregate\Actor\ActorDescription;
use Src\Aci\Domain\Aggregate\Actor\ActorName;
use Src\Aci\Domain\Aggregate\Actor\ActorRoles;
use Src\Aci\Domain\Aggregate\Actor\ActorType;
use Src\Aci\Domain\Aggregate\Actor\ActorUuid;
use Src\Aci\Domain\UseCase\UpdateActor\UpdateActorUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class UpdateActorCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private UpdateActorUseCase $updateActorUseCase,
    ) {}

    public function __invoke(UpdateActorCommand $command): ActorResponse
    {
        $actor = $this->updateActorUseCase->update(
            ActorUuid::create($command->getUuid()),
            $command->getVersion(),
            ActorName::create($command->getName()),
            ActorDescription::create($command->getDescription()),
            ActorType::create($command->getType()),
            ActorRoles::create($command->getRoles()),
        );

        return ActorResponse::createFromEntity($actor);
    }
}
