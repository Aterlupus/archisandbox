<?php
declare(strict_types=1);

namespace Src\Aic\Application\Collection\CreateCollection;

use Src\Aic\Application\Response\CollectionResponse;
use Src\Aic\Domain\Aggregate\Collection\CollectionDescription;
use Src\Aic\Domain\Aggregate\Collection\CollectionName;
use Src\Aic\Domain\UseCase\CreateCollection\CreateCollectionUseCase;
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
