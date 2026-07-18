<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Generator;

class MessageGenerator
{
    public static function notFoundMessage(
        string $entityName,
        string $entityIdentifierName,
        string $entityIdentifier,
    ): string {
        return sprintf(
            '%s of %s "%s" not found',
            $entityName,
            $entityIdentifierName,
            $entityIdentifier
        );
    }
}
