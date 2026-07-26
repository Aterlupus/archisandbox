<?php
declare(strict_types=1);

namespace Src\Actor\Application\CreateActor;

use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Domain\Aggregate\ActorDescription;
use Src\Actor\Domain\Aggregate\ActorName;
use Src\Actor\Domain\Aggregate\ActorRoles;
use Src\Actor\Domain\Aggregate\ActorType;
use Src\Actor\Domain\UseCase\CreateActor\CreateActorUseCase;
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
