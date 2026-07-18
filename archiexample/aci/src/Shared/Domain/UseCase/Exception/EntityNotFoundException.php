<?php
declare(strict_types=1);

namespace Src\Shared\Domain\UseCase\Exception;

use Exception;
use Src\Core\TypeInspector;
use Src\Shared\Domain\Generator\MessageGenerator;

class EntityNotFoundException extends Exception implements NotFoundExceptionInterface
{
    public function __construct(
        private readonly string $entityClass,
        string $entityIdentifierName,
        object $entityIdentifier
    ) {
        $message = MessageGenerator::notFoundMessage($this->getEntityName(), $entityIdentifierName, $entityIdentifier->getValue());
        parent::__construct($message);
    }

    public function getEntityClass(): string
    {
        return $this->entityClass;
    }

    public function getEntityName(): string
    {
        return TypeInspector::getShortClassName($this->getEntityClass());
    }
}
