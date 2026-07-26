<?php
declare(strict_types=1);

namespace Src\Item\Application\UpdateItem;

use Src\Item\Application\Response\ItemResponse;
use Src\Item\Domain\Aggregate\ItemDescription;
use Src\Item\Domain\Aggregate\ItemName;
use Src\Item\Domain\Aggregate\ItemStatus;
use Src\Item\Domain\Aggregate\ItemType;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\UseCase\UpdateItem\UpdateItemUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class UpdateItemCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private UpdateItemUseCase $updateItemUseCase,
    ) {}

    public function __invoke(UpdateItemCommand $command): ItemResponse
    {
        $item = $this->updateItemUseCase->update(
            ItemUuid::create($command->getUuid()),
            $command->getVersion(),
            ItemName::create($command->getName()),
            ItemDescription::create($command->getDescription()),
            ItemStatus::create($command->getStatus()),
            ItemType::create($command->getType()),
        );

        return ItemResponse::createFromEntity($item);
    }
}
