<?php
declare(strict_types=1);

namespace Src\Item\Application\DeleteItem;

use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\UseCase\DeleteItem\DeleteItemUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class DeleteItemCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private DeleteItemUseCase $deleteItemUseCase,
    ) {}

    public function __invoke(DeleteItemCommand $command): string
    {
        return $this->deleteItemUseCase->delete(
            ItemUuid::create($command->getUuid()),
            $command->getVersion(),
        )->getValue();
    }
}
