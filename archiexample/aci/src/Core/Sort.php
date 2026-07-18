<?php
declare(strict_types=1);

namespace Src\Core;

class Sort
{
    public static function getSortedBy(array $values, callable $extractValue): array
    {
        usort(
            $values,
            fn($a, $b) => $extractValue($a) <=> $extractValue($b),
        );

        return $values;
    }
}
