<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractDateTimeValueObjectType;
use Src\Collection\Domain\Aggregate\CollectionCreatedAt;

final class CollectionCreatedAtType extends AbstractDateTimeValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return CollectionCreatedAt::class;
    }
}
