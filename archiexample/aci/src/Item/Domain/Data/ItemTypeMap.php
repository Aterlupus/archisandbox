<?php
declare(strict_types=1);

namespace Src\Item\Domain\Data;

use Src\Core\Map\AbstractConstantsMap;

class ItemTypeMap extends AbstractConstantsMap
{
    public const string MATERIAL = 'material';
    public const string VIRTUAL = 'virtual';
    public const string ABSTRACT = 'abstract';

    public static function getInitialType(): string
    {
        return self::MATERIAL;
    }
}
