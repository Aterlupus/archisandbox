<?php
declare(strict_types=1);

namespace Src\Aic\Application\Collection\RemoveItemFromCollection;

use Src\Aic\Application\Response\CollectionResponse;
use Src\Aic\Domain\Aggregate\Collection\CollectionUuid;
use Src\Aic\Domain\Aggregate\Item\ItemUuid;
use Src\Aic\Domain\UseCase\RemoveItemFromCollection\RemoveItemFromCollectionUseCase;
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
