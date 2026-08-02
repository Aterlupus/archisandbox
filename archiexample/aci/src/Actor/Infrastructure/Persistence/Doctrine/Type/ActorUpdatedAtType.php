<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractNullableDateTimeValueObjectType;
use Src\Actor\Domain\Aggregate\ActorUpdatedAt;

final class ActorUpdatedAtType extends AbstractNullableDateTimeValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorUpdatedAt::class;
    }
}
