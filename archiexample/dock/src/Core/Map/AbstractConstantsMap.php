<?php
declare(strict_types=1);

namespace Src\Core\Map;

use ReflectionClass;

abstract class AbstractConstantsMap extends AbstractMap
{
    protected static function loadAllValues(): array
    {
        $reflection = new ReflectionClass(static::class);
        return array_values($reflection->getConstants());
    }
}
