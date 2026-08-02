<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractTextValueObjectType;
use Src\Collection\Domain\Aggregate\CollectionDescription;

final class CollectionDescriptionType extends AbstractTextValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return CollectionDescription::class;
    }
}
