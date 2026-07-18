<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Repository;

use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;

/**
 * @method void delete(AbstractAggregateArrayObject $object)
 */
interface EntityRepositoryInterface extends RepositoryInterface
{
    public function findOneBy(array $criteria): ?AbstractAggregateArrayObject;

    public function findOneByUuid(string $uuid): ?AbstractAggregateArrayObject;
}
