<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Aggregate\AggregateObject;

use Src\Core\Json\JsonParser;
use Src\Shared\Domain\Aggregate\AbstractAggregateObject;

class AbstractAggregateJsonObject extends AbstractAggregateObject
{
    public function getValue(): string
    {
        return JsonParser::encode($this->jsonSerialize());
    }

    public function getSerializableValue(): string
    {
        return JsonParser::encode($this->jsonSerialize());
    }
}
