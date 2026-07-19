<?php
declare(strict_types=1);

namespace Src\Aci\Domain\UseCase\UpdateCollection;

use Src\Aci\Domain\Aggregate\Collection\Collection;
use Src\Aci\Domain\Aggregate\Collection\CollectionDescription;
use Src\Aci\Domain\Aggregate\Collection\CollectionName;
use Src\Aci\Domain\Aggregate\Collection\CollectionUuid;
use Src\Aci\Domain\Exception\VersionMismatchException;
use Src\Aci\Domain\Repository\CollectionRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class UpdateCollectionUseCase
{
    public function __construct(
        private CollectionRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     */
    public function update(
        CollectionUuid $uuid,
        int $version,
        CollectionName $name,
        CollectionDescription $description,
    ): Collection {
        $collection = $this->findCollectionOrFail($uuid);
        $this->assertVersion($collection, $version);

        $updatedCollection = $collection->update($name, $description);
        $this->repository->save($updatedCollection);

        return $updatedCollection;
    }

    /**
     * @throws EntityNotFoundByUuidException
     */
    private function findCollectionOrFail(CollectionUuid $uuid): Collection
    {
        $collection = $this->repository->findByUuid($uuid->getValue());

        if (null === $collection) {
            throw new EntityNotFoundByUuidException(Collection::class, $uuid);
        }

        return $collection;
    }

    /**
     * @throws VersionMismatchException
     */
    private function assertVersion(Collection $collection, int $expectedVersion): void
    {
        if ($collection->getVersion()->getValue() !== $expectedVersion) {
            throw new VersionMismatchException(
                Collection::class,
                $expectedVersion,
                $collection->getVersion()->getValue(),
            );
        }
    }
}
