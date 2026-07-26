<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Arrange\Mother;

use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorDescription;
use Src\Actor\Domain\Aggregate\ActorName;
use Src\Actor\Domain\Aggregate\ActorRoles;
use Src\Actor\Domain\Aggregate\ActorType;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Actor\Domain\Data\ActorTypeMap;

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
