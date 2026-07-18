<?php
declare(strict_types=1);

namespace Src\Aic\Application\Actor\SetActorItemRole;

use Src\Aic\Application\Response\ActorItemRoleResponse;
use Src\Aic\Domain\Aggregate\Actor\ActorUuid;
use Src\Aic\Domain\Aggregate\ActorItemRole\ActorItemRoleRole;
use Src\Aic\Domain\Aggregate\Item\ItemUuid;
use Src\Aic\Domain\UseCase\SetActorItemRole\SetActorItemRoleUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class SetActorItemRoleCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private SetActorItemRoleUseCase $setActorItemRoleUseCase,
    ) {}

    public function __invoke(SetActorItemRoleCommand $command): ActorItemRoleResponse
    {
        $actorItemRole = $this->setActorItemRoleUseCase->set(
            ActorUuid::create($command->getUuid()),
            $command->getVersion(),
            ItemUuid::create($command->getItemUuid()),
            ActorItemRoleRole::create($command->getRole()),
        );

        return ActorItemRoleResponse::createFromEntity($actorItemRole);
    }
}
