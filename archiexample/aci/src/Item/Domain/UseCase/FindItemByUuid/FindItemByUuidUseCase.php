<?php
declare(strict_types=1);

namespace Src\Item\Domain\UseCase\FindItemByUuid;

use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\Repository\ItemRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class FindItemByUuidUseCase
{
    public function __construct(
        private ItemRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     */
    public function find(ItemUuid $uuid): Item
    {
        $item = $this->repository->findByUuid($uuid->getValue());

        if (null === $item) {
            throw new EntityNotFoundByUuidException(Item::class, $uuid);
        }

        return $item;
    }
}
