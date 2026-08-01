<?php
declare(strict_types=1);

namespace Src\Actor\Application\GetActorItemRoleByActorAndItem;

use Src\Actor\Application\Response\ActorItemRoleResponse;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\UseCase\FindActorItemRoleByActorAndItem\FindActorItemRoleByActorAndItemUseCase;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Shared\Application\CQRS\QueryHandlerInterface;

readonly class GetActorItemRoleByActorAndItemQueryHandler implements QueryHandlerInterface
{
    public function __construct(
        private FindActorItemRoleByActorAndItemUseCase $findActorItemRoleByActorAndItemUseCase,
    ) {}

    public function __invoke(GetActorItemRoleByActorAndItemQuery $query): ActorItemRoleResponse
    {
        $assignment = $this->findActorItemRoleByActorAndItemUseCase->find(
            ActorUuid::create($query->getActorUuid()),
            ItemUuid::create($query->getItemUuid()),
        );

        return ActorItemRoleResponse::createFromEntity($assignment);
    }
}
