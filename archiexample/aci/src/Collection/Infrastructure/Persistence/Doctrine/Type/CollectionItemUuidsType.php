<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractStringCollectionJsonType;
use Src\Collection\Domain\Aggregate\CollectionItemUuids;

final class CollectionItemUuidsType extends AbstractStringCollectionJsonType
{
    protected function getValueObjectClass(): string
    {
        return CollectionItemUuids::class;
    }
}
