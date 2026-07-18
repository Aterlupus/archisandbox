<?php
declare(strict_types=1);

namespace Src\Core\Map\Exception;

use Exception;

class UnallowedMapKeyException extends Exception
{
    public function __construct(
        private readonly string $mapClass,
        private readonly string $mapKey
    ) {
        parent::__construct($this->getExceptionMessage());
    }

    protected function getExceptionMessage(): string
    {
        return sprintf('Unallowed key "%s" for Map of class %s', $this->getMapKey(), $this->getMapClass());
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
