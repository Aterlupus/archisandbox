<?php
declare(strict_types=1);

namespace Src\Aic\Application\Actor\UpdateActor;

use Src\Aic\Application\Response\ActorResponse;
use Src\Aic\Domain\Aggregate\Actor\ActorDescription;
use Src\Aic\Domain\Aggregate\Actor\ActorName;
use Src\Aic\Domain\Aggregate\Actor\ActorRoles;
use Src\Aic\Domain\Aggregate\Actor\ActorType;
use Src\Aic\Domain\Aggregate\Actor\ActorUuid;
use Src\Aic\Domain\UseCase\UpdateActor\UpdateActorUseCase;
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
