<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Transaction;

interface TransactionHandlerInterface
{
    public static function beginTransaction(): void;

    public static function commit(): void;

    public static function rollback(): void;
}
