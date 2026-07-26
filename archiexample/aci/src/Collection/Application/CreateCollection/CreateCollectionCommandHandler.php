<?php
declare(strict_types=1);

namespace Src\Collection\Application\CreateCollection;

use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Domain\Aggregate\CollectionDescription;
use Src\Collection\Domain\Aggregate\CollectionName;
use Src\Collection\Domain\UseCase\CreateCollection\CreateCollectionUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class CreateCollectionCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private CreateCollectionUseCase $createCollectionUseCase,
    ) {}

    public function __invoke(CreateCollectionCommand $command): CollectionResponse
    {
        $collection = $this->createCollectionUseCase->create(
            CollectionName::create($command->getName()),
            CollectionDescription::create($command->getDescription()),
        );

        return CollectionResponse::createFromEntity($collection);
    }
}
