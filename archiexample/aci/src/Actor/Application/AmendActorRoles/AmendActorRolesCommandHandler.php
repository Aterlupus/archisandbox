<?php
declare(strict_types=1);

namespace Src\Actor\Application\AmendActorRoles;

use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Domain\Aggregate\ActorRoles;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\UseCase\AmendActorRoles\AmendActorRolesUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class AmendActorRolesCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private AmendActorRolesUseCase $amendActorRolesUseCase,
    ) {}

    public function __invoke(AmendActorRolesCommand $command): ActorResponse
    {
        $actor = $this->amendActorRolesUseCase->amend(
            ActorUuid::create($command->getUuid()),
            $command->getVersion(),
            ActorRoles::create($command->getRoles()),
        );

        return ActorResponse::createFromEntity($actor);
    }
}
