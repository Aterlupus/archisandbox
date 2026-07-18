<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Database\Eloquent;

use Illuminate\Database\Eloquent\Model;

abstract class AbstractModel extends Model
{
    abstract public static function getCacheableIdentifiers(): array;
}
