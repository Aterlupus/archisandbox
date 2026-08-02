<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractTextValueObjectType;
use Src\Actor\Domain\Aggregate\ActorDescription;

final class ActorDescriptionType extends AbstractTextValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorDescription::class;
    }
}
