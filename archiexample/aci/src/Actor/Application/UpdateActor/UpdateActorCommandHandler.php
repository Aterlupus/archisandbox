<?php
declare(strict_types=1);

namespace Src\Actor\Application\UpdateActor;

use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Domain\Aggregate\ActorDescription;
use Src\Actor\Domain\Aggregate\ActorName;
use Src\Actor\Domain\Aggregate\ActorRoles;
use Src\Actor\Domain\Aggregate\ActorType;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\UseCase\UpdateActor\UpdateActorUseCase;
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
