<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractStringValueObjectType;
use Src\Item\Domain\Aggregate\ItemStatus;

final class ItemStatusType extends AbstractStringValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ItemStatus::class;
    }
}
