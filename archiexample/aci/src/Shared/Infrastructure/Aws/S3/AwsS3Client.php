<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Aws\S3;

use Aws\S3\S3Client;
use Src\Core\Files\FileGetter;
use Src\Shared\Infrastructure\Illuminate\Support\Facades\Log\S3Logger;
use Src\Shared\Infrastructure\Aws\Credentials\AwsCredentialsProvider;

class AwsS3Client implements AwsS3ClientInterface
{
    public function __construct(
        private readonly S3Logger $logger,
    ) {}

    public function storeFile(
        string $key,
        string $realPath,
    ): void {
        $this->storeContent(
            $key,
            self::getFileContent($realPath)
        );
    }

    public function storeContent(
        string $key,
        string $content,
    ): void {
        $request = [
            'Bucket' => self::getAwsS3Bucket(),
            'Key' => $key,
            'Body' => $content,
        ];

        $this->logger->logS3PutObjectRequest($request);

        $response = self::getS3Client()->putObject($request);

        $this->logger->logS3PutObjectResponse($response);
    }

    public function delete(
        string $key
    ): void {
        $request = [
            'Bucket' => self::getAwsS3Bucket(),
            'Key' => $key,
        ];

        $this->logger->logS3DeleteObjectRequest($request);

        $response = self::getS3Client()->deleteObject($request);

        $this->logger->logS3DeleteObjectResponse($response);
    }

    private static function getFileContent(string $realPath): string
    {
        return FileGetter::getContents($realPath);
    }

    private static function getS3Client(): S3Client
    {
        $parameters = [
            'region' => self::getAwsRegion(),
            'credentials' => AwsCredentialsProvider::getSSO(),
        ];

        return new S3Client($parameters);
    }

    private static function getAwsRegion(): string
    {
        return env('AWS_S3_REGION');
    }

    private static function getAwsS3Bucket(): string
    {
        return env('AWS_S3_BUCKET');
    }
}
