<?php
declare(strict_types=1);

namespace Src\Aci\Domain\UseCase\CreateCollection;

use Src\Aci\Domain\Aggregate\Collection\Collection;
use Src\Aci\Domain\Aggregate\Collection\CollectionDescription;
use Src\Aci\Domain\Aggregate\Collection\CollectionName;
use Src\Aci\Domain\Aggregate\Collection\CollectionUuid;
use Src\Aci\Domain\Repository\CollectionRepositoryInterface;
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
