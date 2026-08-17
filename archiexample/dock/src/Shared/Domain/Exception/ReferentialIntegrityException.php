<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Exception;

use RuntimeException;

class ReferentialIntegrityException extends RuntimeException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
