<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractStringValueObjectType;
use Src\Collection\Domain\Aggregate\CollectionUuid;

final class CollectionUuidType extends AbstractStringValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return CollectionUuid::class;
    }
}
