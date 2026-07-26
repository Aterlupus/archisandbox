<?php
declare(strict_types=1);

namespace Src\Collection\Domain\UseCase\CreateCollection;

use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Aggregate\CollectionDescription;
use Src\Collection\Domain\Aggregate\CollectionName;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Shared\Domain\UuidGenerator;

readonly class CreateCollectionUseCase
{
    public function __construct(
        private CollectionRepositoryInterface $repository,
    ) {}

    public function create(
        CollectionName $name,
        CollectionDescription $description,
    ): Collection {
        $collection = Collection::create(
            CollectionUuid::create(UuidGenerator::generate()),
            $name,
            $description,
        );

        $this->repository->save($collection);

        return $collection;
    }
}
