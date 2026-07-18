<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Exception;

use InvalidArgumentException;

class DomainValidationException extends InvalidArgumentException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
