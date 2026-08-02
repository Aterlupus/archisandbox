<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractStringValueObjectType;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleUuid;

final class ActorItemRoleUuidType extends AbstractStringValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorItemRoleUuid::class;
    }
}
