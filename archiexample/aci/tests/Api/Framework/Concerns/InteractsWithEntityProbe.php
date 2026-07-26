<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Concerns;

use App\Tests\Api\Framework\Probe\AciEntityProbe;
use App\Tests\Api\Framework\Probe\EntityProbeInterface;
use Doctrine\DBAL\Connection;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Item\Domain\Repository\ItemRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

trait InteractsWithEntityProbe
{
    private ?EntityProbeInterface $entityProbe = null;

    protected function configureEntityProbe(Connection $connection): void
    {
        $container = WebTestCase::getContainer();

        $this->entityProbe = new AciEntityProbe(
            $connection,
            $container->get(ItemRepositoryInterface::class),
            $container->get(CollectionRepositoryInterface::class),
            $container->get(ActorRepositoryInterface::class),
            $container->get(ActorItemRoleRepositoryInterface::class),
        );
    }

    protected function getEntityProbe(): EntityProbeInterface
    {
        if ($this->entityProbe === null) {
            throw new \LogicException('Entity probe has not been configured.');
        }

        return $this->entityProbe;
    }
}
