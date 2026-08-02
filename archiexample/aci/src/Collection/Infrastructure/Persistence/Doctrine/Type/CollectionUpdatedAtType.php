<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractNullableDateTimeValueObjectType;
use Src\Collection\Domain\Aggregate\CollectionUpdatedAt;

final class CollectionUpdatedAtType extends AbstractNullableDateTimeValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return CollectionUpdatedAt::class;
    }
}
