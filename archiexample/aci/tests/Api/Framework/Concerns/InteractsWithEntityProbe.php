<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Concerns;

use App\Tests\Api\Framework\Probe\EloquentEntityProbe;
use App\Tests\Api\Framework\Probe\EntityProbeInterface;

trait InteractsWithEntityProbe
{
    private ?EntityProbeInterface $entityProbe = null;

    protected function getEntityProbe(): EntityProbeInterface
    {
        return $this->entityProbe ??= new EloquentEntityProbe();
    }
}
