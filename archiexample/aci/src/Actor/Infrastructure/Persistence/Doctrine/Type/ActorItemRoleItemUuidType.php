<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractStringValueObjectType;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleItemUuid;

final class ActorItemRoleItemUuidType extends AbstractStringValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorItemRoleItemUuid::class;
    }
}
