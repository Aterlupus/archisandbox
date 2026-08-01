<?php
declare(strict_types=1);

namespace Src\Actor\Application\GetActorByUuid;

use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\UseCase\FindActorByUuid\FindActorByUuidUseCase;
use Src\Shared\Application\CQRS\QueryHandlerInterface;

readonly class GetActorByUuidQueryHandler implements QueryHandlerInterface
{
    public function __construct(
        private FindActorByUuidUseCase $findActorByUuidUseCase,
    ) {}

    public function __invoke(GetActorByUuidQuery $query): ActorResponse
    {
        $actor = $this->findActorByUuidUseCase->find(ActorUuid::create($query->getUuid()));

        return ActorResponse::createFromEntity($actor);
    }
}
