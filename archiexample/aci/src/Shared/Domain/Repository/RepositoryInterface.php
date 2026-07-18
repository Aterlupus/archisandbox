<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Repository;

use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;

interface RepositoryInterface
{
    public function findOneByUuid(string $uuid): ?AbstractAggregateArrayObject;
}
