<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Repository\Exception;

use Exception;

class InvalidSortingDirectionException extends Exception
{
    public function __construct(string $direction)
    {
        $message = sprintf('Invalid sorting direction "%s".', $direction);
        parent::__construct($message);
    }
}
