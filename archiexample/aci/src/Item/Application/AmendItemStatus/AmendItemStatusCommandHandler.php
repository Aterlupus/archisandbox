<?php
declare(strict_types=1);

namespace Src\Item\Application\AmendItemStatus;

use Src\Item\Application\Response\ItemResponse;
use Src\Item\Domain\Aggregate\ItemStatus;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\UseCase\AmendItemStatus\AmendItemStatusUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class AmendItemStatusCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private AmendItemStatusUseCase $amendItemStatusUseCase,
    ) {}

    public function __invoke(AmendItemStatusCommand $command): ItemResponse
    {
        $item = $this->amendItemStatusUseCase->amend(
            ItemUuid::create($command->getUuid()),
            $command->getVersion(),
            ItemStatus::create($command->getStatus()),
        );

        return ItemResponse::createFromEntity($item);
    }
}
