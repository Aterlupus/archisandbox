<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractDateTimeValueObjectType;
use Src\Item\Domain\Aggregate\ItemCreatedAt;

final class ItemCreatedAtType extends AbstractDateTimeValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ItemCreatedAt::class;
    }
}
