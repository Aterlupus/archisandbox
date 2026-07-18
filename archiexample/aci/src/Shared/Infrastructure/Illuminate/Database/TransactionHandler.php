<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Database;

use Exception;
use Illuminate\Support\Facades\DB;
use Src\Shared\Domain\Transaction\TransactionHandlerInterface;
use Src\Shared\Infrastructure\Illuminate\Database\Exception\TransactionHandlerFailedException;

class TransactionHandler implements TransactionHandlerInterface
{
    /**
     * @throws TransactionHandlerFailedException
     */
    public static function beginTransaction(): void
    {
        try {
            DB::beginTransaction();
        } catch (Exception $e) {
            throw new TransactionHandlerFailedException(__METHOD__, $e);
        }
    }

    /**
     * @throws TransactionHandlerFailedException
     */
    public static function commit(): void
    {
        try {
            DB::commit();
        } catch (Exception $e) {
            throw new TransactionHandlerFailedException(__METHOD__, $e);
        }
    }

    /**
     * @throws TransactionHandlerFailedException
     */
    public static function rollback(): void
    {
        try {
            DB::rollBack();
        } catch (Exception $e) {
            throw new TransactionHandlerFailedException(__METHOD__, $e);
        }
    }
}
