<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\Exception;

use InvalidArgumentException;
use Src\Core\TypeInspector;

class InvalidObjectException extends InvalidArgumentException
{
    public function __construct(mixed $value, string $voClass, string $expectedClass)
    {
        $message = sprintf(
            'The value "%s" of type "%s" and class "%s" is not available for "%s" object collection. Value must be of "%s" class',
            json_encode($value),
            gettype($value),
            TypeInspector::getType($value),
            $voClass,
            $expectedClass,
        );
        parent::__construct($message);
    }
}
