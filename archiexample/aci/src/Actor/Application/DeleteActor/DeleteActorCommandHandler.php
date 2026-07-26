<?php
declare(strict_types=1);

namespace Src\Actor\Application\DeleteActor;

use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\UseCase\DeleteActor\DeleteActorUseCase;
use Src\Shared\Application\CQRS\CommandHandlerInterface;

readonly class DeleteActorCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private DeleteActorUseCase $deleteActorUseCase,
    ) {}

    public function __invoke(DeleteActorCommand $command): string
    {
        return $this->deleteActorUseCase->delete(
            ActorUuid::create($command->getUuid()),
            $command->getVersion(),
        )->getValue();
    }
}
