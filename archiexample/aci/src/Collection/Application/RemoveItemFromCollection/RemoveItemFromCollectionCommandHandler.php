<?php
declare(strict_types=1);

namespace Src\Collection\Application\RemoveItemFromCollection;

use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Collection\Domain\UseCase\RemoveItemFromCollection\RemoveItemFromCollectionUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class RemoveItemFromCollectionCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private RemoveItemFromCollectionUseCase $removeItemFromCollectionUseCase,
    ) {}

    public function __invoke(RemoveItemFromCollectionCommand $command): CollectionResponse
    {
        $collection = $this->removeItemFromCollectionUseCase->remove(
            CollectionUuid::create($command->getUuid()),
            $command->getVersion(),
            ItemUuid::create($command->getItemUuid()),
        );

        return CollectionResponse::createFromEntity($collection);
    }
}
