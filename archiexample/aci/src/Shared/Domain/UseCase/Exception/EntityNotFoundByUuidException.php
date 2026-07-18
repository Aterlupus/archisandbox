<?php
declare(strict_types=1);

namespace Src\Shared\Domain\UseCase\Exception;

use Src\Shared\Domain\ValueObject\String\AbstractStringValueObject;
use Src\Shared\Domain\ValueObject\String\Uuid\AbstractUuidValueObject;

class EntityNotFoundByUuidException extends EntityNotFoundException
{
    public function __construct(
        string $entityClass,
        private readonly AbstractUuidValueObject $entityUuid
    ) {
        parent::__construct($entityClass, 'uuid', $entityUuid);
    }

    public function getEntityUuid(): AbstractStringValueObject
    {
        return $this->entityUuid;
    }
}
