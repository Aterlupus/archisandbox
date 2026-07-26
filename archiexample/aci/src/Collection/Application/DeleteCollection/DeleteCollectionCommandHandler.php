<?php
declare(strict_types=1);

namespace Src\Collection\Application\DeleteCollection;

use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Collection\Domain\UseCase\DeleteCollection\DeleteCollectionUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class DeleteCollectionCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private DeleteCollectionUseCase $deleteCollectionUseCase,
    ) {}

    public function __invoke(DeleteCollectionCommand $command): string
    {
        return $this->deleteCollectionUseCase->delete(
            CollectionUuid::create($command->getUuid()),
            $command->getVersion(),
        )->getValue();
    }
}
