<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Aws\S3;

interface AwsS3ClientInterface
{
    public function storeFile(
        string $key,
        string $realPath,
    ): void;

    public function storeContent(
        string $key,
        string $content,
    ): void;

    public function delete(
        string $key,
    ): void;
}
