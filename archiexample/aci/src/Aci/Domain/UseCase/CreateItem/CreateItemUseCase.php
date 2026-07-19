<?php
declare(strict_types=1);

namespace Src\Aci\Domain\UseCase\CreateItem;

use Src\Aci\Domain\Aggregate\Item\Item;
use Src\Aci\Domain\Aggregate\Item\ItemDescription;
use Src\Aci\Domain\Aggregate\Item\ItemName;
use Src\Aci\Domain\Aggregate\Item\ItemStatus;
use Src\Aci\Domain\Aggregate\Item\ItemType;
use Src\Aci\Domain\Aggregate\Item\ItemUuid;
use Src\Aci\Domain\Repository\ItemRepositoryInterface;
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
