<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractIntegerValueObjectType;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRoleVersion;

final class ActorItemRoleVersionType extends AbstractIntegerValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorItemRoleVersion::class;
    }
}
