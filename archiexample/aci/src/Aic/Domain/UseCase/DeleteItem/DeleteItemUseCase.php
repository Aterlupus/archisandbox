<?php
declare(strict_types=1);

namespace Src\Aic\Domain\UseCase\DeleteItem;

use Src\Aic\Domain\Aggregate\Item\Item;
use Src\Aic\Domain\Aggregate\Item\ItemUuid;
use Src\Aic\Domain\Exception\ReferentialIntegrityException;
use Src\Aic\Domain\Exception\VersionMismatchException;
use Src\Aic\Domain\Repository\ItemRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class DeleteItemUseCase
{
    public function __construct(
        private ItemRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     * @throws ReferentialIntegrityException
     */
    public function delete(ItemUuid $uuid, int $version): ItemUuid
    {
        $item = $this->findItemOrFail($uuid);
        $this->assertVersion($item, $version);
        $this->assertNotReferencedByCollection($uuid);

        $this->repository->delete($item);

        return $uuid;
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

    /**
     * @throws ReferentialIntegrityException
     */
    private function assertNotReferencedByCollection(ItemUuid $uuid): void
    {
        if ($this->repository->isReferencedByCollection($uuid->getValue())) {
            throw new ReferentialIntegrityException(
                'Item cannot be deleted because it is referenced by a collection.',
            );
        }
    }
}
