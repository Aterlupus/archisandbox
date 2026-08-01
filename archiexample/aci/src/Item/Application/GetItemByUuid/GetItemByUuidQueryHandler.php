<?php
declare(strict_types=1);

namespace Src\Item\Application\GetItemByUuid;

use Src\Item\Application\Response\ItemResponse;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\UseCase\FindItemByUuid\FindItemByUuidUseCase;
use Src\Shared\Application\CQRS\QueryHandlerInterface;

readonly class GetItemByUuidQueryHandler implements QueryHandlerInterface
{
    public function __construct(
        private FindItemByUuidUseCase $findItemByUuidUseCase,
    ) {}

    public function __invoke(GetItemByUuidQuery $query): ItemResponse
    {
        $item = $this->findItemByUuidUseCase->find(ItemUuid::create($query->getUuid()));

        return ItemResponse::createFromEntity($item);
    }
}
