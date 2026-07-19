<?php
declare(strict_types=1);

namespace Src\Aci\Application\Collection\DeleteCollection;

use Src\Aci\Domain\Aggregate\Collection\CollectionUuid;
use Src\Aci\Domain\UseCase\DeleteCollection\DeleteCollectionUseCase;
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
