<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Support\Facades\Log;

use Aws\Result as AwsResult;
use Illuminate\Http\Request;

class MediaConvertLogger extends AbstractLogger
{
    private const string CHANNEL = 'aws_mediaconvert';

    protected static function getChannel(): string
    {
        return self::CHANNEL;
    }

    public function logMediaConvertJobRequest(array $requestParams): void
    {
        self::info('MediaConvert request sent', [
            'request' => $requestParams,
        ]);
    }

    public function logMediaConvertJobResponse(AwsResult $response): void
    {
        self::info('MediaConvert response received', [
            'response' => $response->toArray(),
        ]);
    }

    public static function logMediaConvertWebhookRequest(Request $request): void
    {
        self::info('MediaConvert webhook request received', [
            'request' => $request->all(),
        ]);
    }
}
