<?php
declare(strict_types=1);

namespace Src\Aic\Application\Collection\AddItemToCollection;

use Src\Aic\Application\Response\CollectionResponse;
use Src\Aic\Domain\Aggregate\Collection\CollectionUuid;
use Src\Aic\Domain\Aggregate\Item\ItemUuid;
use Src\Aic\Domain\UseCase\AddItemToCollection\AddItemToCollectionUseCase;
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
