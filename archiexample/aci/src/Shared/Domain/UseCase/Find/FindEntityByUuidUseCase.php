<?php
declare(strict_types=1);

namespace Src\Shared\Domain\UseCase\Find;

use Src\Shared\Domain\Repository\RepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;
use Src\Shared\Domain\ValueObject\String\Uuid\AbstractUuidValueObject;

readonly class FindEntityByUuidUseCase
{
    public function __construct(
        private RepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     */
    public function find(AbstractUuidValueObject $entityUuid): object
    {
        $entity = $this->repository->findOneByUuid($entityUuid->getValue());

        if (null === $entity) {
            throw new EntityNotFoundByUuidException($this->repository::getDomainModelClass(), $entityUuid);
        }

        return $entity;
    }
}
