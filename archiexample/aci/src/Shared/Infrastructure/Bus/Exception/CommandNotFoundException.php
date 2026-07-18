<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus\Exception;

use Exception;

class CommandNotFoundException extends Exception
{
    public function __construct(string $commandClass)
    {
        $message = sprintf('Command "%s" not found.', $commandClass);
        parent::__construct($message);
    }
}
