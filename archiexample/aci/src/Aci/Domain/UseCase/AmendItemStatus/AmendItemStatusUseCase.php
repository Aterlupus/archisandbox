<?php
declare(strict_types=1);

namespace Src\Aci\Domain\UseCase\AmendItemStatus;

use Src\Aci\Domain\Aggregate\Item\Item;
use Src\Aci\Domain\Aggregate\Item\ItemStatus;
use Src\Aci\Domain\Aggregate\Item\ItemUuid;
use Src\Aci\Domain\Exception\VersionMismatchException;
use Src\Aci\Domain\Repository\ItemRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class AmendItemStatusUseCase
{
    public function __construct(
        private ItemRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     */
    public function amend(
        ItemUuid $uuid,
        int $version,
        ItemStatus $status,
    ): Item {
        $item = $this->findItemOrFail($uuid);
        $this->assertVersion($item, $version);

        $updatedItem = $item->amendStatus($status);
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
