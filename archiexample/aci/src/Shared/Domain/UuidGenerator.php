<?php
declare(strict_types=1);

namespace Src\Shared\Domain;

use Ramsey\Uuid\Uuid as RamseyUuid;

class UuidGenerator implements UuidGeneratorInterface
{
    public static function generate(): string
    {
        return RamseyUuid::uuid4()->toString();
    }

    public static function generateMany(int $count): array
    {
        return array_map(
            fn(int $number) => self::generate(),
            range(1, $count)
        );
    }
}
