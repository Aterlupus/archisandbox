<?php
declare(strict_types=1);

namespace Src\Shared\Domain\File\Exception;

use Exception;

class InvalidImageFileException extends Exception
{
    public function __construct(string $filepath)
    {
        $message = sprintf('Invalid image file "%s"', $filepath);
        parent::__construct($message);
    }
}
