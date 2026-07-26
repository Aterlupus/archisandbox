<?php
declare(strict_types=1);

namespace Src\Collection\Application\UpdateCollection;

use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Domain\Aggregate\CollectionDescription;
use Src\Collection\Domain\Aggregate\CollectionName;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Collection\Domain\UseCase\UpdateCollection\UpdateCollectionUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class UpdateCollectionCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private UpdateCollectionUseCase $updateCollectionUseCase,
    ) {}

    public function __invoke(UpdateCollectionCommand $command): CollectionResponse
    {
        $collection = $this->updateCollectionUseCase->update(
            CollectionUuid::create($command->getUuid()),
            $command->getVersion(),
            CollectionName::create($command->getName()),
            CollectionDescription::create($command->getDescription()),
        );

        return CollectionResponse::createFromEntity($collection);
    }
}
