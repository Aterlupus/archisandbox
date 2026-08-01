<?php
declare(strict_types=1);

namespace Src\Actor\Application\RemoveActorItemRole;

use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Actor\Domain\UseCase\RemoveActorItemRole\RemoveActorItemRoleUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class RemoveActorItemRoleCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private RemoveActorItemRoleUseCase $removeActorItemRoleUseCase,
    ) {}

    public function __invoke(RemoveActorItemRoleCommand $command): void
    {
        $this->removeActorItemRoleUseCase->remove(
            ActorUuid::create($command->getUuid()),
            $command->getVersion(),
            ItemUuid::create($command->getItemUuid()),
        );
    }
}
