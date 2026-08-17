<?php
declare(strict_types=1);

namespace Src\Shared\Domain\File\ValueObject;

use Stringable;

interface FileInterface
{
    public function getFilename(): Stringable|string;

    public function isImage(): bool;

    public function isVideo(): bool;
}
