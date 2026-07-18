<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Repository;

use Src\Aic\Domain\Aggregate\Collection\Collection;

interface CollectionRepositoryInterface
{
    public function save(Collection $collection): void;

    public function findByUuid(string $uuid): ?Collection;

    public function delete(Collection $collection): void;

    public function existsByUuid(string $uuid): bool;
}
