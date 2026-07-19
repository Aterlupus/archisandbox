<?php
declare(strict_types=1);

namespace Src\Aci\Application\Collection\UpdateCollection;

use Src\Aci\Application\Response\CollectionResponse;
use Src\Aci\Domain\Aggregate\Collection\CollectionDescription;
use Src\Aci\Domain\Aggregate\Collection\CollectionName;
use Src\Aci\Domain\Aggregate\Collection\CollectionUuid;
use Src\Aci\Domain\UseCase\UpdateCollection\UpdateCollectionUseCase;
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
