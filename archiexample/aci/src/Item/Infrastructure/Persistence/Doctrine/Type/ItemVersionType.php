<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractIntegerValueObjectType;
use Src\Item\Domain\Aggregate\ItemVersion;

final class ItemVersionType extends AbstractIntegerValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ItemVersion::class;
    }
}
