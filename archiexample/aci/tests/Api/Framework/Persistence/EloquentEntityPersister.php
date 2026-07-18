<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Persistence;

use Illuminate\Database\Eloquent\Model;

final class EloquentEntityPersister implements EntityPersisterInterface
{
    public function save(object $entity): void
    {
        if (!$entity instanceof Model) {
            throw new \InvalidArgumentException(sprintf(
                'Expected %s instance, got %s.',
                Model::class,
                $entity::class,
            ));
        }

        $entity->save();
    }
}
