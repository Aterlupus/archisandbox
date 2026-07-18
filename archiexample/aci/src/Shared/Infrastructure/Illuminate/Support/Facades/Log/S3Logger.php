<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Support\Facades\Log;

use Aws\Result as AwsResult;

class S3Logger extends AbstractLogger
{
    private const string CHANNEL = 'aws_s3';

    protected static function getChannel(): string
    {
        return self::CHANNEL;
    }

    public function logS3PutObjectRequest(array $request): void
    {
        if (array_key_exists('Body', $request)) {
            $request['Body'] = sprintf('[[[Body length: %s]]]', strlen($request['Body']));
        }

        self::info('S3 object put request sent', [
            'request' => $request,
        ]);
    }

    public function logS3PutObjectResponse(AwsResult $response): void
    {
        self::info('S3 object put response returned', [
            'response' => $response->toArray(),
        ]);
    }

    public function logS3DeleteObjectRequest(array $request): void
    {
        self::info('S3 object delete request sent', [
            'request' => $request,
        ]);
    }

    public function logS3DeleteObjectResponse(AwsResult $response): void
    {
        self::info('S3 object delete response returned', [
            'response' => $response->toArray(),
        ]);
    }
}
