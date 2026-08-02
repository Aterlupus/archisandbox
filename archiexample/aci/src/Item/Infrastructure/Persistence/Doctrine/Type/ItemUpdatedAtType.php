<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractNullableDateTimeValueObjectType;
use Src\Item\Domain\Aggregate\ItemUpdatedAt;

final class ItemUpdatedAtType extends AbstractNullableDateTimeValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ItemUpdatedAt::class;
    }
}
