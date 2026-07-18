<?php
declare(strict_types=1);

namespace Src\Aic\Domain\UseCase\CreateItem;

use Src\Aic\Domain\Aggregate\Item\Item;
use Src\Aic\Domain\Aggregate\Item\ItemDescription;
use Src\Aic\Domain\Aggregate\Item\ItemName;
use Src\Aic\Domain\Aggregate\Item\ItemStatus;
use Src\Aic\Domain\Aggregate\Item\ItemType;
use Src\Aic\Domain\Aggregate\Item\ItemUuid;
use Src\Aic\Domain\Repository\ItemRepositoryInterface;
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
