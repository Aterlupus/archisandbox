<?php
declare(strict_types=1);

namespace Src\Item\Domain\Data;

use Src\Core\Map\AbstractConstantsMap;

class ItemStatusMap extends AbstractConstantsMap
{
    public const string PLANNED = 'planned';
    public const string EXISTING = 'existing';
    public const string LIQUIDATED = 'liquidated';

    public static function getInitialStatus(): string
    {
        return self::PLANNED;
    }
}
