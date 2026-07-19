<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Repository;

use Src\Aci\Domain\Aggregate\Item\Item;

interface ItemRepositoryInterface
{
    public function save(Item $item): void;

    public function findByUuid(string $uuid): ?Item;

    public function delete(Item $item): void;

    public function existsByUuid(string $uuid): bool;

    public function isReferencedByCollection(string $itemUuid): bool;
}
