<?php
declare(strict_types=1);

namespace Src\Collection\Domain\UseCase\DeleteCollection;

use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

readonly class DeleteCollectionUseCase
{
    public function __construct(
        private CollectionRepositoryInterface $repository,
    ) {}

    /**
     * @throws EntityNotFoundByUuidException
     * @throws VersionMismatchException
     */
    public function delete(CollectionUuid $uuid, int $version): CollectionUuid
    {
        $collection = $this->findCollectionOrFail($uuid);
        $this->assertVersion($collection, $version);

        $this->repository->delete($collection);

        return $uuid;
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
