<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Aggregate;

use Src\Shared\Domain\ValueObject\DateTime\AbstractNullableDateTimeValueObject;

readonly class ActorUpdatedAt extends AbstractNullableDateTimeValueObject
{
}
