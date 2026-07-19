<?php
declare(strict_types=1);

namespace Src\Aci\Application\Collection\CreateCollection;

use Src\Aci\Application\Response\CollectionResponse;
use Src\Aci\Domain\Aggregate\Collection\CollectionDescription;
use Src\Aci\Domain\Aggregate\Collection\CollectionName;
use Src\Aci\Domain\UseCase\CreateCollection\CreateCollectionUseCase;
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
