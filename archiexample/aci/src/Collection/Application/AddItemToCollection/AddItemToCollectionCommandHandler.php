<?php
declare(strict_types=1);

namespace Src\Collection\Application\AddItemToCollection;

use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Collection\Domain\UseCase\AddItemToCollection\AddItemToCollectionUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class AddItemToCollectionCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private AddItemToCollectionUseCase $addItemToCollectionUseCase,
    ) {}

    public function __invoke(AddItemToCollectionCommand $command): CollectionResponse
    {
        $collection = $this->addItemToCollectionUseCase->add(
            CollectionUuid::create($command->getUuid()),
            $command->getVersion(),
            ItemUuid::create($command->getItemUuid()),
        );

        return CollectionResponse::createFromEntity($collection);
    }
}
