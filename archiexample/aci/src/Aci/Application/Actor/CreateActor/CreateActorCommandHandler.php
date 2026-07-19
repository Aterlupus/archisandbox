<?php
declare(strict_types=1);

namespace Src\Aci\Application\Actor\CreateActor;

use Src\Aci\Application\Response\ActorResponse;
use Src\Aci\Domain\Aggregate\Actor\ActorDescription;
use Src\Aci\Domain\Aggregate\Actor\ActorName;
use Src\Aci\Domain\Aggregate\Actor\ActorRoles;
use Src\Aci\Domain\Aggregate\Actor\ActorType;
use Src\Aci\Domain\UseCase\CreateActor\CreateActorUseCase;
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
