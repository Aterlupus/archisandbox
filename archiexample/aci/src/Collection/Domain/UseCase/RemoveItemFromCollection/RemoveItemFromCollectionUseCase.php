<?php
declare(strict_types=1);

namespace Src\Collection\Domain\UseCase\RemoveItemFromCollection;

use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class RemoveItemFromCollectionUseCase
{
    public function __construct(
        private CollectionRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     */
    public function remove(
        CollectionUuid $collectionUuid,
        int $version,
        ItemUuid $itemUuid,
    ): Collection {
        $collection = $this->findCollectionOrFail($collectionUuid);
        $this->assertVersion($collection, $version);

        $updatedCollection = $collection->removeItem($itemUuid->getValue());
        $this->repository->save($updatedCollection);

        return $updatedCollection;
    }

    /**
     * @throws EntityNotFoundByUuidException
     */
    private function findCollectionOrFail(CollectionUuid $uuid): Collection
    {
        $collection = $this->repository->findByUuid($uuid->getValue());

        if (null === $collection) {
            throw new EntityNotFoundByUuidException(Collection::class, $uuid);
        }

        return $collection;
    }

    /**
     * @throws VersionMismatchException
     */
    private function assertVersion(Collection $collection, int $expectedVersion): void
    {
        if ($collection->getVersion()->getValue() !== $expectedVersion) {
            throw new VersionMismatchException(
                Collection::class,
                $expectedVersion,
                $collection->getVersion()->getValue(),
            );
        }
    }
}
