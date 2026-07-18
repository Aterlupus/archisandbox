<?php
declare(strict_types=1);

namespace Src\Shared\Domain\File\ValueObject;

use JsonSerializable;

interface UploadedFileInterface extends FileInterface, JsonSerializable
{
    public static function createFromUploadedFiles(array $uploadedFiles): array;

    public function getFilename(): string;

    public function isImage(): bool;

    public function isVideo(): bool;

    public function getRealPath(): string;
}
