<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Aws\AwsClient;

use Aws\MediaConvert\MediaConvertClient;
use Src\Shared\Infrastructure\Illuminate\Support\Facades\Log\MediaConvertLogger;
use Src\Shared\Infrastructure\Aws\Credentials\AwsCredentialsProvider;

class AwsMediaConvertClient implements AwsMediaConvertClientInterface
{
    public function __construct(
        private readonly MediaConvertLogger $logger,
    ) {}

    public function scheduleVideoConversion(string $fileInput): string
    {
        $inputFile = [
            'FileInput' => $fileInput,
            'AudioSelectors' => [
                'Audio Selector 1' => [
                    'Offset' => 0,
                    'DefaultSelection' => 'DEFAULT',
                    'ProgramSelection' => 1,
                    'SelectorType' => 'TRACK',
                ],
            ],
        ];

        $outputFile = config('video.mediaconvert');

        $params = [
            'Role' => env('AWS_IAM_ARN'),
            'Settings' => [
                'Inputs' => [$inputFile],
                'OutputGroups' => [$outputFile],
                'AdAvailOffset' => 0,
                'UserMetadata' => [
                    'env' => config('app.env'),
                ],
            ],
            'UserMetadata' => [
                'env' => config('app.env'),
            ],
        ];

        $mediaConvert = self::getMediaConvertClient();

        $this->logger->logMediaConvertJobRequest($params);

        $result = $mediaConvert->createJob($params);

        $this->logger->logMediaConvertJobResponse($result);

        return $result['Job']['Id'];
    }

    private function getMediaConvertClient(): MediaConvertClient
    {
        $parameters = [
            'region' => env('AWS_S3_REGION'),
            'version' => '2017-08-29',
            'endpoint' => env('AWS_MEDIACONVERT_ACCOUNT_URL'),
            'credentials' => AwsCredentialsProvider::getSSO(),
        ];

        return new MediaConvertClient($parameters);
    }
}
