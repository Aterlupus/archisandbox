<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Arrange\Mother;

use App\Tests\Api\Framework\Persistence\EntityPersisterInterface;

abstract class AbstractMother
{
    private static EntityPersisterInterface $entityPersister;

    public static function setEntityPersister(EntityPersisterInterface $entityPersister): void
    {
        self::$entityPersister = $entityPersister;
    }

    protected static function save(object $aggregate): void
    {
        self::$entityPersister->save($aggregate);
    }
}
