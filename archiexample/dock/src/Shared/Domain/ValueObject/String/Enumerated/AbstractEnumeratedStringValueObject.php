<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\String\Enumerated;

use Src\Shared\Domain\ValueObject\EnumeratedValueObjectTrait;
use Src\Shared\Domain\ValueObject\String\AbstractStringValueObject;

abstract readonly class AbstractEnumeratedStringValueObject extends AbstractStringValueObject
{
    use EnumeratedValueObjectTrait;

    public function __construct(string $value)
    {
        self::assertValueIsAvailable($value);
        parent::__construct($value);
    }
}
