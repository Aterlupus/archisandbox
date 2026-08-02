<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractDateTimeValueObjectType;
use Src\Actor\Domain\Aggregate\ActorCreatedAt;

final class ActorCreatedAtType extends AbstractDateTimeValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorCreatedAt::class;
    }
}
