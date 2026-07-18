<?php
declare(strict_types=1);

namespace Src\Core\Map\Exception\InvalidMapKey;

use Src\Core\Map\Exception\InvalidMapKeyException;

class InvalidMonthException extends InvalidMapKeyException
{
    protected function getExceptionMessage(): string
    {
        return sprintf('Invalid month "%s"', $this->getMapKey());
    }
}
