<?php
declare(strict_types=1);

namespace Src\Aic\Application\Actor\RemoveActorItemRole;

use Src\Aic\Domain\Aggregate\Actor\ActorUuid;
use Src\Aic\Domain\Aggregate\Item\ItemUuid;
use Src\Aic\Domain\UseCase\RemoveActorItemRole\RemoveActorItemRoleUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class RemoveActorItemRoleCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private RemoveActorItemRoleUseCase $removeActorItemRoleUseCase,
    ) {}

    /**
     * @return array{actorUuid: string, itemUuid: string}
     */
    public function __invoke(RemoveActorItemRoleCommand $command): array
    {
        return $this->removeActorItemRoleUseCase->remove(
            ActorUuid::create($command->getUuid()),
            $command->getVersion(),
            ItemUuid::create($command->getItemUuid()),
        );
    }
}
