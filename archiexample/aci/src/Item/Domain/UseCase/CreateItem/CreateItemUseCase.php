<?php
declare(strict_types=1);

namespace Src\Item\Domain\UseCase\CreateItem;

use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Aggregate\ItemDescription;
use Src\Item\Domain\Aggregate\ItemName;
use Src\Item\Domain\Aggregate\ItemStatus;
use Src\Item\Domain\Aggregate\ItemType;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\Repository\ItemRepositoryInterface;
use Src\Shared\Domain\UuidGenerator;

readonly class CreateItemUseCase
{
    public function __construct(
        private ItemRepositoryInterface $repository,
    ) {}

    public function create(
        ItemName $name,
        ItemDescription $description,
        ItemStatus $status,
        ItemType $type,
    ): Item {
        $item = Item::create(
            ItemUuid::create(UuidGenerator::generate()),
            $name,
            $description,
            $status,
            $type,
        );

        $this->repository->save($item);

        return $item;
    }
}
