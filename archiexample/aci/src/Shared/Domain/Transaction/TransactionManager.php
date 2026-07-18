<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Transaction;

use RuntimeException;
use Src\Core\Debug\Debug;
use Src\Shared\Domain\Bus\EventBusInterface;
use Src\Shared\Domain\Event\EventInterface;
use Throwable;

class TransactionManager
{
    private static TransactionHandlerInterface $transactionHandler;

    private static RepositoryModelCacheRegisterInterface $repositoryModelCacheRegister;

    private static EventBusInterface $eventBus;

    private static int $semaphore = 0;

    public static function initialize(
        TransactionHandlerInterface $transactionHandler,
        RepositoryModelCacheRegisterInterface $repositoryModelCacheRegister,
        EventBusInterface $eventBus,
    ): void {
        self::$transactionHandler = $transactionHandler;
        self::$repositoryModelCacheRegister = $repositoryModelCacheRegister;
        self::$eventBus = $eventBus;
    }

    public static function startTransaction(): void
    {
        if (0 == self::$semaphore) {
            self::beginTransaction();
        }

        self::$semaphore++;
    }

    public static function commitTransaction(): void
    {
        self::$semaphore--;

        if (0 == self::$semaphore) {
            self::commit();
            self::dispatchStoredDomainEvents();
        } else if (self::$semaphore < 0) {
            throw new RuntimeException('Transaction semaphore is negative');
        }
    }

    public static function abortTransaction(): void
    {
        if (self::shouldManageTransactions()) {
            self::$repositoryModelCacheRegister->transactionAborted();
            self::$transactionHandler->rollback();
        }
    }

    public static function transaction(callable $callback): mixed
    {
        self::startTransaction();

        try {
            $result = $callback();
            self::commitTransaction();
        } catch (Throwable $e) {
            self::abortTransaction();
            throw $e;
        }

        return $result;
    }

    public static function isDuringTransaction(): bool
    {
        return self::$semaphore > 0;
    }

    public static function clearSemaphore(): void
    {
        self::$semaphore = 0;
    }

    private static function beginTransaction(): void
    {
        if (self::shouldManageTransactions()) {
            self::$transactionHandler->beginTransaction();
        }
    }

    private static function commit(): void
    {
        if (self::shouldManageTransactions()) {
            try {
                self::$transactionHandler->commit();
            } catch (Throwable $e) {
                self::abortTransaction();
                throw $e;
            }
        }
    }

    private static function shouldManageTransactions(): bool
    {
        if (env('DB_ENABLE_EXTERNAL_DOCUMENT_DB') || Debug::isGlobal('shouldManageTransactions', true)) {
            return true;
        } else {
            return false === in_array(config('app.env'), ['testing', 'local']);
        }
    }

    /*
     * Domain Events
     */

    private static array $storedDomainEvents = [];

    public static function addDomainEventToTransaction(EventInterface $event): void
    {
        self::$storedDomainEvents[] = $event;
    }

    public static function dispatchStoredDomainEvents(): void
    {
        self::$eventBus->dispatchMany(self::$storedDomainEvents);
        self::$storedDomainEvents = [];
    }

    public static function getStoredDomainEventsCount(): int
    {
        return count(self::$storedDomainEvents);
    }
}
