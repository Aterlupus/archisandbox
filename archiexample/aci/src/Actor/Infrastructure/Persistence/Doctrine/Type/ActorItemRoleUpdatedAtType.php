<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractNullableDateTimeValueObjectType;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleUpdatedAt;

final class ActorItemRoleUpdatedAtType extends AbstractNullableDateTimeValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorItemRoleUpdatedAt::class;
    }
}
