<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractDateTimeValueObjectType;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleCreatedAt;

final class ActorItemRoleCreatedAtType extends AbstractDateTimeValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorItemRoleCreatedAt::class;
    }
}
