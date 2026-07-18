<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Persistence;

use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineEntityPersister implements EntityPersisterInterface
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function save(object $entity): void
    {
        $this->entityManager->persist($entity);
        $this->entityManager->flush();
    }
}
