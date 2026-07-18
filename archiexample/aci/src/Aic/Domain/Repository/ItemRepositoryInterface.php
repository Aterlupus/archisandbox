<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Repository;

use Src\Aic\Domain\Aggregate\Item\Item;

interface ItemRepositoryInterface
{
    public function save(Item $item): void;

    public function findByUuid(string $uuid): ?Item;

    public function delete(Item $item): void;

    public function existsByUuid(string $uuid): bool;

    public function isReferencedByCollection(string $itemUuid): bool;
}
