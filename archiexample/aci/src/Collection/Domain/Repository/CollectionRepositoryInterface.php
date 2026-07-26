<?php
declare(strict_types=1);

namespace Src\Collection\Domain\Repository;

use Src\Collection\Domain\Aggregate\Collection;

interface CollectionRepositoryInterface
{
    public function save(Collection $collection): void;

    public function findByUuid(string $uuid): ?Collection;

    public function delete(Collection $collection): void;

    public function existsByUuid(string $uuid): bool;
}
