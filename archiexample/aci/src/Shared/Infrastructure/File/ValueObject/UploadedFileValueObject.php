<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\File\ValueObject;

use Src\Core\Files\FilepathParser;
use Src\Core\Map\FileExtensionsMap;
use Src\Shared\Domain\File\ValueObject\UploadedFileInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

readonly class UploadedFileValueObject implements UploadedFileInterface
{
    public function __construct(
        private string $filename,
        private string $originalFilename,
        private string $mimeType,
        private string $realPath,
    ) {}

    public static function createFromUploadedFile(UploadedFile $uploadedFile): self
    {
        return new self(
            self::generateNewFilename($uploadedFile->getClientOriginalName()),
            $uploadedFile->getClientOriginalName(),
            $uploadedFile->getClientMimeType(),
            $uploadedFile->getRealPath(),
        );
    }

    private static function generateNewFilename(string $originalFilename): string
    {
        return sprintf(
            '%s_%s_%s',
            date('Y-m-d_H-i-s'),
            uniqid(),
            str_replace(' ', '_', $originalFilename),
        );
    }

    public static function createFromUploadedFiles(array $uploadedFiles): array
    {
        return array_map(
            fn(UploadedFile $uploadedFile) => self::createFromUploadedFile($uploadedFile),
            $uploadedFiles
        );
    }

    public function getFilename(): string
    {
        return $this->filename;
    }

    public function getOriginalFilename(): string
    {
        return $this->originalFilename;
    }

    public function getExtension(): string
    {
        return FilepathParser::getExtension($this->getOriginalFilename());
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function isImage(): bool
    {
        if ('application/octet-stream' === $this->getMimeType()) {
            return FileExtensionsMap::isImageExtension($this->getExtension());
        } else {
            return str_starts_with($this->getMimeType(), 'image/');
        }
    }

    public function isVideo(): bool
    {
        if ('application/octet-stream' === $this->getMimeType()) {
            return FileExtensionsMap::isVideoExtension($this->getExtension());
        } else {
            return str_starts_with($this->getMimeType(), 'video/');
        }
    }

    public function getRealPath(): string
    {
        return $this->realPath;
    }

    public function jsonSerialize(): array
    {
        return [
            'filename' => $this->getFilename(),
            'originalFilename' => $this->getOriginalFilename(),
            'mimeType' => $this->getMimeType(),
            'realPath' => $this->getRealPath(),
        ];
    }
}
