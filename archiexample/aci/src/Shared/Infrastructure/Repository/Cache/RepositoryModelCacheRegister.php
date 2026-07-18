<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Repository\Cache;

use Src\Shared\Domain\Transaction\RepositoryModelCacheRegisterInterface;
use Src\Shared\Infrastructure\Illuminate\Database\Eloquent\AbstractModel;

class RepositoryModelCacheRegister implements RepositoryModelCacheRegisterInterface
{
    private static array $changedModels = [];

    private static bool $wasTransactionAborted = false;

    public static function add(AbstractModel $model): void
    {
        self::$changedModels[] = $model;
    }

    public static function getChangedModels(): array
    {
        return self::$changedModels;
    }

    public function transactionAborted(): void
    {
        self::$wasTransactionAborted = true;
    }

    public static function wasTransactionAborted(): bool
    {
        return self::$wasTransactionAborted;
    }

    public static function clear(): void
    {
        self::$changedModels = [];
        self::$wasTransactionAborted = false;
    }
}
