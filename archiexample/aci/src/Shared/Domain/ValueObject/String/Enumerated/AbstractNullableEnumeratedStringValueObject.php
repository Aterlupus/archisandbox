<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\String\Enumerated;

use Src\Shared\Domain\ValueObject\EnumeratedValueObjectTrait;
use Src\Shared\Domain\ValueObject\String\AbstractNullableStringValueObject;

abstract readonly class AbstractNullableEnumeratedStringValueObject extends AbstractNullableStringValueObject
{
    use EnumeratedValueObjectTrait;

    public function __construct(?string $value)
    {
        self::assertValueIsAvailable($value);
        parent::__construct($value);
    }
}
