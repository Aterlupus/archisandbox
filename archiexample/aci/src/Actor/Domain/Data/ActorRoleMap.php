<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Data;

use Src\Core\Map\AbstractConstantsMap;

class ActorRoleMap extends AbstractConstantsMap
{
    public const string OWNER = 'owner';
    public const string VIEWER = 'viewer';
    public const string CONSUMER = 'consumer';
    public const string PRODUCER = 'producer';
}
