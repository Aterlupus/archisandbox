<?php
declare(strict_types=1);

namespace Src\Item\Domain\Aggregate;

use Src\Shared\Domain\ValueObject\DateTime\AbstractNullableDateTimeValueObject;

readonly class ItemUpdatedAt extends AbstractNullableDateTimeValueObject
{
}
