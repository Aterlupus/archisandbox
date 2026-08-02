<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractIntegerValueObjectType;
use Src\Collection\Domain\Aggregate\CollectionVersion;

final class CollectionVersionType extends AbstractIntegerValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return CollectionVersion::class;
    }
}
