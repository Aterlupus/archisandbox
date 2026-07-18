<?php
declare(strict_types=1);

namespace Src\Shared\Domain;

interface UuidGeneratorInterface
{
    public static function generate(): string;

    public static function generateMany(int $count): array;
}
