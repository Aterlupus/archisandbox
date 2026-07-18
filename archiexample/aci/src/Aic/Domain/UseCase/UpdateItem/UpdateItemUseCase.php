<?php
declare(strict_types=1);

namespace Src\Aic\Domain\UseCase\UpdateItem;

use Src\Aic\Domain\Aggregate\Item\Item;
use Src\Aic\Domain\Aggregate\Item\ItemDescription;
use Src\Aic\Domain\Aggregate\Item\ItemName;
use Src\Aic\Domain\Aggregate\Item\ItemStatus;
use Src\Aic\Domain\Aggregate\Item\ItemType;
use Src\Aic\Domain\Aggregate\Item\ItemUuid;
use Src\Aic\Domain\Exception\VersionMismatchException;
use Src\Aic\Domain\Repository\ItemRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class UpdateItemUseCase
{
    public function __construct(
        private ItemRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     */
    public function update(
        ItemUuid $uuid,
        int $version,
        ItemName $name,
        ItemDescription $description,
        ItemStatus $status,
        ItemType $type,
    ): Item {
        $item = $this->findItemOrFail($uuid);
        $this->assertVersion($item, $version);

        $updatedItem = $item->update($name, $description, $status, $type);
        $this->repository->save($updatedItem);

        return $updatedItem;
    }

    /**
     * @throws EntityNotFoundByUuidException
     */
    private function findItemOrFail(ItemUuid $uuid): Item
    {
        $item = $this->repository->findByUuid($uuid->getValue());

        if (null === $item) {
            throw new EntityNotFoundByUuidException(Item::class, $uuid);
        }

        return $item;
    }

    /**
     * @throws VersionMismatchException
     */
    private function assertVersion(Item $item, int $expectedVersion): void
    {
        if ($item->getVersion()->getValue() !== $expectedVersion) {
            throw new VersionMismatchException(
                Item::class,
                $expectedVersion,
                $item->getVersion()->getValue(),
            );
        }
    }
}
