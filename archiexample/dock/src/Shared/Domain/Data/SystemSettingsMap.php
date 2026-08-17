<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Data;

use Src\Core\Map\AbstractConstantsMap;

class SystemSettingsMap extends AbstractConstantsMap
{
    const string DATE_FORMAT = 'Y-m-d';
    const string DATETIME_FORMAT = 'Y-m-d H:i:s';
}
