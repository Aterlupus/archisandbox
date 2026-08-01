<?php
declare(strict_types=1);

namespace Src\Collection\Application\CreateCollection;

use Src\Collection\Domain\Aggregate\CollectionDescription;
use Src\Collection\Domain\Aggregate\CollectionName;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Collection\Domain\UseCase\CreateCollection\CreateCollectionUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class CreateCollectionCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private CreateCollectionUseCase $createCollectionUseCase,
    ) {}

    public function __invoke(CreateCollectionCommand $command): void
    {
        $this->createCollectionUseCase->create(
            CollectionUuid::create($command->getUuid()),
            CollectionName::create($command->getName()),
            CollectionDescription::create($command->getDescription()),
        );
    }
}
