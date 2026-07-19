<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Arrange\Mother;

use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use Src\Aci\Domain\Aggregate\Actor\Actor;
use Src\Aci\Domain\Aggregate\Actor\ActorDescription;
use Src\Aci\Domain\Aggregate\Actor\ActorName;
use Src\Aci\Domain\Aggregate\Actor\ActorRoles;
use Src\Aci\Domain\Aggregate\Actor\ActorType;
use Src\Aci\Domain\Aggregate\Actor\ActorUuid;
use Src\Aci\Domain\Data\ActorRoleMap;
use Src\Aci\Domain\Data\ActorTypeMap;

final class ActorMother extends AbstractMother
{
    /**
     * @param string[] $roles
     */
    public static function create(
        string $name = 'Test Actor',
        string $description = 'Test actor description',
        string $type = ActorTypeMap::PERSON,
        array $roles = [ActorRoleMap::OWNER],
    ): Actor {
        $actor = Actor::create(
            ActorUuid::createNew(),
            ActorName::create($name),
            ActorDescription::create($description),
            ActorType::create($type),
            ActorRoles::create($roles),
        );

        self::save($actor);

        return $actor;
    }
}
