<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\String\Collection\Enumerated;

use Src\Shared\Domain\ValueObject\EnumeratedValueObjectTrait;
use Src\Shared\Domain\ValueObject\String\Collection\AbstractStringCollectionValueObject;

abstract class AbstractEnumeratedStringCollectionValueObject extends AbstractStringCollectionValueObject
{
    use EnumeratedValueObjectTrait;

    public function __construct(array $value)
    {
        self::assertValuesAreAvailable($value);
        parent::__construct($value);
    }
}
