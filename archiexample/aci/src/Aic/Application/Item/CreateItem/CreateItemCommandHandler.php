<?php
declare(strict_types=1);

namespace Src\Aic\Application\Item\CreateItem;

use Src\Aic\Application\Response\ItemResponse;
use Src\Aic\Domain\Aggregate\Item\ItemDescription;
use Src\Aic\Domain\Aggregate\Item\ItemName;
use Src\Aic\Domain\Aggregate\Item\ItemStatus;
use Src\Aic\Domain\Aggregate\Item\ItemType;
use Src\Aic\Domain\UseCase\CreateItem\CreateItemUseCase;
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
