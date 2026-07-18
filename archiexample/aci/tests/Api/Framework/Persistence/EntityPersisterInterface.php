<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Persistence;

interface EntityPersisterInterface
{
    public function save(object $entity): void;
}
