<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\Exception;

use InvalidArgumentException;
use Src\Core\ValueParser;

class ValueNotAvailableException extends InvalidArgumentException
{
    public function __construct(
        mixed $value,
        array $availableValues
    ) {
        $message = sprintf(
            'The value "%s" is not available. Available values are: %s',
            ValueParser::serializeValue($value),
            implode(', ', $availableValues)
        );
        parent::__construct($message);
    }
}
