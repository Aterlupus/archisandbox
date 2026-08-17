<?php
declare(strict_types=1);

namespace Src\Shared\Domain\UseCase\Exception;

use Src\Shared\Domain\ValueObject\String\Identifier\AbstractIdentifierValueObject;

class EntityNotFoundByIdException extends EntityNotFoundException
{
    public function __construct(
        string $entityClass,
        private readonly AbstractIdentifierValueObject $entityId
    ) {
        parent::__construct($entityClass, 'id', $entityId);
    }

    public function getEntityId(): AbstractIdentifierValueObject
    {
        return $this->entityId;
    }
}
