<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractTextValueObjectType;
use Src\Item\Domain\Aggregate\ItemDescription;

final class ItemDescriptionType extends AbstractTextValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ItemDescription::class;
    }
}
