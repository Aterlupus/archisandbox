<?php
declare(strict_types=1);

namespace Src\Collection\Application\GetCollectionByUuid;

use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Collection\Domain\UseCase\FindCollectionByUuid\FindCollectionByUuidUseCase;
use Src\Shared\Application\CQRS\QueryHandlerInterface;

readonly class GetCollectionByUuidQueryHandler implements QueryHandlerInterface
{
    public function __construct(
        private FindCollectionByUuidUseCase $findCollectionByUuidUseCase,
    ) {}

    public function __invoke(GetCollectionByUuidQuery $query): CollectionResponse
    {
        $collection = $this->findCollectionByUuidUseCase->find(CollectionUuid::create($query->getUuid()));

        return CollectionResponse::createFromEntity($collection);
    }
}
