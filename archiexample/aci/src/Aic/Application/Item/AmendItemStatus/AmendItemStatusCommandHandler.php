<?php
declare(strict_types=1);

namespace Src\Aic\Application\Item\AmendItemStatus;

use Src\Aic\Application\Response\ItemResponse;
use Src\Aic\Domain\Aggregate\Item\ItemStatus;
use Src\Aic\Domain\Aggregate\Item\ItemUuid;
use Src\Aic\Domain\UseCase\AmendItemStatus\AmendItemStatusUseCase;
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
