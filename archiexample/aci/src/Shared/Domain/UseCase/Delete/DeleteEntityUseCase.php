<?php
declare(strict_types=1);

namespace Src\Shared\Domain\UseCase\Delete;

use Src\Shared\Domain\Repository\EntityRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;
use Src\Shared\Domain\UseCase\Find\FindEntityByUuidUseCase;
use Src\Shared\Domain\ValueObject\String\Uuid\AbstractUuidValueObject;

readonly class DeleteEntityUseCase
{
    public function __construct(
        private EntityRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     */
    public function deleteByUuid(AbstractUuidValueObject $entityUuid): void
    {
        $findEntityByUuidUseCase = new FindEntityByUuidUseCase($this->repository);
        $entity = $findEntityByUuidUseCase->find($entityUuid);

        $this->repository->delete($entity);
    }
}
