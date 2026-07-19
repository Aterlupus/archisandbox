<?php
declare(strict_types=1);

namespace Src\Aci\Application\Item\CreateItem;

use Src\Aci\Application\Response\ItemResponse;
use Src\Aci\Domain\Aggregate\Item\ItemDescription;
use Src\Aci\Domain\Aggregate\Item\ItemName;
use Src\Aci\Domain\Aggregate\Item\ItemStatus;
use Src\Aci\Domain\Aggregate\Item\ItemType;
use Src\Aci\Domain\UseCase\CreateItem\CreateItemUseCase;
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
