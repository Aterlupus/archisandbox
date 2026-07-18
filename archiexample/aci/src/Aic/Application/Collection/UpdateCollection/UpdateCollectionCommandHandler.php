<?php
declare(strict_types=1);

namespace Src\Aic\Application\Collection\UpdateCollection;

use Src\Aic\Application\Response\CollectionResponse;
use Src\Aic\Domain\Aggregate\Collection\CollectionDescription;
use Src\Aic\Domain\Aggregate\Collection\CollectionName;
use Src\Aic\Domain\Aggregate\Collection\CollectionUuid;
use Src\Aic\Domain\UseCase\UpdateCollection\UpdateCollectionUseCase;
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
