<?php
declare(strict_types=1);

namespace Src\Aic\Application\Item\UpdateItem;

use Src\Aic\Application\Response\ItemResponse;
use Src\Aic\Domain\Aggregate\Item\ItemDescription;
use Src\Aic\Domain\Aggregate\Item\ItemName;
use Src\Aic\Domain\Aggregate\Item\ItemStatus;
use Src\Aic\Domain\Aggregate\Item\ItemType;
use Src\Aic\Domain\Aggregate\Item\ItemUuid;
use Src\Aic\Domain\UseCase\UpdateItem\UpdateItemUseCase;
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
