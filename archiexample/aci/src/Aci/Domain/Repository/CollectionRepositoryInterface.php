<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Repository;

use Src\Aci\Domain\Aggregate\Collection\Collection;

interface CollectionRepositoryInterface
{
    public function save(Collection $collection): void;

    public function findByUuid(string $uuid): ?Collection;

    public function delete(Collection $collection): void;

    public function existsByUuid(string $uuid): bool;
}
