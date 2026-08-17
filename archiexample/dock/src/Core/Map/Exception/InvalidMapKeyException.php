<?php
declare(strict_types=1);

namespace Src\Core\Map\Exception;

use Exception;

class InvalidMapKeyException extends Exception
{
    public function __construct(
        private readonly string $mapClass,
        private readonly string $mapKey
    ) {
        parent::__construct($this->getExceptionMessage());
    }

    protected function getExceptionMessage(): string
    {
        return sprintf('Invalid key "%s" for Map of class %s', $this->getMapKey(), $this->getMapClass());
    }

    public function getMapClass(): string
    {
        return $this->mapClass;
    }

    public function getMapKey(): string
    {
        return $this->mapKey;
    }
}
