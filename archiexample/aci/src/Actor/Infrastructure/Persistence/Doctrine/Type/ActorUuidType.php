<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractStringValueObjectType;
use Src\Actor\Domain\Aggregate\ActorUuid;

final class ActorUuidType extends AbstractStringValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorUuid::class;
    }
}
