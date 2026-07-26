<?php
declare(strict_types=1);

namespace Src\Actor\Application\SetActorItemRole;

use Src\Actor\Application\Response\ActorItemRoleResponse;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleRole;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Actor\Domain\UseCase\SetActorItemRole\SetActorItemRoleUseCase;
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
