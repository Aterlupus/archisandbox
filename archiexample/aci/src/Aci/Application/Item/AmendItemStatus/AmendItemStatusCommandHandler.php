<?php
declare(strict_types=1);

namespace Src\Aci\Application\Item\AmendItemStatus;

use Src\Aci\Application\Response\ItemResponse;
use Src\Aci\Domain\Aggregate\Item\ItemStatus;
use Src\Aci\Domain\Aggregate\Item\ItemUuid;
use Src\Aci\Domain\UseCase\AmendItemStatus\AmendItemStatusUseCase;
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
