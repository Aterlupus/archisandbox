<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractStringCollectionJsonType;
use Src\Actor\Domain\Aggregate\ActorRoles;

final class ActorRolesType extends AbstractStringCollectionJsonType
{
    protected function getValueObjectClass(): string
    {
        return ActorRoles::class;
    }
}
