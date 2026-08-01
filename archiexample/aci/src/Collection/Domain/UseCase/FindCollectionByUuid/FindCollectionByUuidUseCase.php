<?php
declare(strict_types=1);

namespace Src\Collection\Domain\UseCase\FindCollectionByUuid;

use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class FindCollectionByUuidUseCase
{
    public function __construct(
        private CollectionRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     */
    public function find(CollectionUuid $uuid): Collection
    {
        $collection = $this->repository->findByUuid($uuid->getValue());

        if (null === $collection) {
            throw new EntityNotFoundByUuidException(Collection::class, $uuid);
        }

        return $collection;
    }
}
