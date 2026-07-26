<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Data;

use Src\Core\Map\AbstractConstantsMap;

class ActorTypeMap extends AbstractConstantsMap
{
    public const string PERSON = 'person';
    public const string ORGANIZATION = 'organization';
    public const string SYSTEM = 'system';

    public static function getInitialType(): string
    {
        return self::PERSON;
    }
}
