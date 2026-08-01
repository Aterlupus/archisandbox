<?php
declare(strict_types=1);

namespace Src\Actor\Domain\UseCase\FindActorItemRoleByActorAndItem;

use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class FindActorItemRoleByActorAndItemUseCase
{
    public function __construct(
        private ActorItemRoleRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     */
    public function find(ActorUuid $actorUuid, ItemUuid $itemUuid): ActorItemRole
    {
        $assignment = $this->repository->findByActorAndItem(
            $actorUuid->getValue(),
            $itemUuid->getValue(),
        );

        if (null === $assignment) {
            throw new EntityNotFoundByUuidException(ActorItemRole::class, $actorUuid);
        }

        return $assignment;
    }
}
