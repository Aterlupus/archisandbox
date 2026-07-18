<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Aws\AwsClient;

interface AwsMediaConvertClientInterface
{
    public function scheduleVideoConversion(string $fileInput): string;
}
