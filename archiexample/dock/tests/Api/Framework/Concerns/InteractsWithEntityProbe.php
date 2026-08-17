<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Concerns;

use App\Tests\Api\Framework\Probe\EntityProbeInterface;

trait InteractsWithEntityProbe
{
    private ?EntityProbeInterface $entityProbe = null;

    protected function configureEntityProbe(EntityProbeInterface $entityProbe): void
    {
        $this->entityProbe = $entityProbe;
    }

    protected function getEntityProbe(): EntityProbeInterface
    {
        if ($this->entityProbe === null) {
            throw new \LogicException('Entity probe has not been configured.');
        }

        return $this->entityProbe;
    }
}
