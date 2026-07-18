<?php
declare(strict_types=1);

namespace Src\Core;

use ReflectionClass;

class TypeInspector
{
    public static function getShortClassName(object|string $object): string
    {
        return (new ReflectionClass($object))->getShortName();
    }

    public static function getFullClassName(object|string $object): string
    {
        return (new ReflectionClass($object))->getName();
    }

    public static function getType(mixed $variable): string
    {
        return is_object($variable) ? self::getShortClassName($variable) : gettype($variable);
    }

    public static function getFullType(mixed $variable): string
    {
        return is_object($variable) ? self::getFullClassName($variable) : gettype($variable);
    }
}
