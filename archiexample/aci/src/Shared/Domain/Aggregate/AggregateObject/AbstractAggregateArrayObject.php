<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Aggregate\AggregateObject;

use Src\Shared\Domain\Aggregate\AbstractAggregateObject;

abstract class AbstractAggregateArrayObject extends AbstractAggregateObject
{
    public function getValue(): array
    {
        return $this->jsonSerialize();
    }

    public function getSerializableValue(): array
    {
        return $this->getValue();
    }
}
