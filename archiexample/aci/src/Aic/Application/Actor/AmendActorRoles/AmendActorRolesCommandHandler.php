<?php
declare(strict_types=1);

namespace Src\Aic\Application\Actor\AmendActorRoles;

use Src\Aic\Application\Response\ActorResponse;
use Src\Aic\Domain\Aggregate\Actor\ActorRoles;
use Src\Aic\Domain\Aggregate\Actor\ActorUuid;
use Src\Aic\Domain\UseCase\AmendActorRoles\AmendActorRolesUseCase;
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
