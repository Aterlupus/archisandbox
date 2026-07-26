<?php
declare(strict_types=1);

namespace Src\Item\Application\CreateItem;

use Src\Item\Application\Response\ItemResponse;
use Src\Item\Domain\Aggregate\ItemDescription;
use Src\Item\Domain\Aggregate\ItemName;
use Src\Item\Domain\Aggregate\ItemStatus;
use Src\Item\Domain\Aggregate\ItemType;
use Src\Item\Domain\UseCase\CreateItem\CreateItemUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class CreateItemCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private CreateItemUseCase $createItemUseCase,
    ) {}

    public function __invoke(CreateItemCommand $command): ItemResponse
    {
        $item = $this->createItemUseCase->create(
            ItemName::create($command->getName()),
            ItemDescription::create($command->getDescription()),
            ItemStatus::create($command->getStatus()),
            ItemType::create($command->getType()),
        );

        return ItemResponse::createFromEntity($item);
    }
}
