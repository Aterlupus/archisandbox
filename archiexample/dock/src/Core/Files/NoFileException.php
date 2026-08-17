<?php
declare(strict_types=1);

namespace Src\Core\Files;

use Exception;

class NoFileException extends Exception
{
    public function __construct(string $filePath)
    {
        $message = sprintf('No file found in: %s', $filePath);
        parent::__construct($message);
    }
}

