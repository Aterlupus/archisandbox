<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine\Type;

use Src\Shared\Infrastructure\Persistence\Doctrine\Type\AbstractIntegerValueObjectType;
use Src\Actor\Domain\Aggregate\ActorVersion;

final class ActorVersionType extends AbstractIntegerValueObjectType
{
    protected function getValueObjectClass(): string
    {
        return ActorVersion::class;
    }
}
