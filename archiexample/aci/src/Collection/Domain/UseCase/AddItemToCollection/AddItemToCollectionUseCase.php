<?php
declare(strict_types=1);

namespace Src\Collection\Domain\UseCase\AddItemToCollection;

use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Item\Domain\Repository\ItemRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class AddItemToCollectionUseCase
{
    public function __construct(
        private CollectionRepositoryInterface $collectionRepository,
        private ItemRepositoryInterface $itemRepository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     */
    public function add(
        CollectionUuid $collectionUuid,
        int $version,
        ItemUuid $itemUuid,
    ): Collection {
        $collection = $this->findCollectionOrFail($collectionUuid);
        $this->assertVersion($collection, $version);
        $this->assertItemExists($itemUuid);

        $updatedCollection = $collection->addItem($itemUuid->getValue());
        $this->collectionRepository->save($updatedCollection);

        return $updatedCollection;
    }

    /**
     * @throws EntityNotFoundByUuidException
     */
    private function findCollectionOrFail(CollectionUuid $uuid): Collection
    {
        $collection = $this->collectionRepository->findByUuid($uuid->getValue());

        if (null === $collection) {
            throw new EntityNotFoundByUuidException(Collection::class, $uuid);
        }

        return $collection;
    }

    /**
     * @throws EntityNotFoundByUuidException
     */
    private function assertItemExists(ItemUuid $itemUuid): void
    {
        if (false === $this->itemRepository->existsByUuid($itemUuid->getValue())) {
            throw new EntityNotFoundByUuidException(Item::class, $itemUuid);
        }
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
