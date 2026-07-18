<?php
declare(strict_types=1);

namespace Src\Aic\Application\Actor\CreateActor;

use Src\Aic\Application\Response\ActorResponse;
use Src\Aic\Domain\Aggregate\Actor\ActorDescription;
use Src\Aic\Domain\Aggregate\Actor\ActorName;
use Src\Aic\Domain\Aggregate\Actor\ActorRoles;
use Src\Aic\Domain\Aggregate\Actor\ActorType;
use Src\Aic\Domain\UseCase\CreateActor\CreateActorUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class CreateActorCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private CreateActorUseCase $createActorUseCase,
    ) {}

    public function __invoke(CreateActorCommand $command): ActorResponse
    {
        $actor = $this->createActorUseCase->create(
            ActorName::create($command->getName()),
            ActorDescription::create($command->getDescription()),
            ActorType::create($command->getType()),
            ActorRoles::create($command->getRoles()),
        );

        return ActorResponse::createFromEntity($actor);
    }
}
