<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractStringValueObjectType;
use Src\Collection\Domain\Aggregate\CollectionName;

final class CollectionNameType extends AbstractStringValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return CollectionName::class;
    }
}
