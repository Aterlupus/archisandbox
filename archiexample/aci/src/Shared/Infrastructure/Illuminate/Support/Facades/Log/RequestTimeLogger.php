<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use Src\Shared\Domain\Data\SystemSettingsMap;
use Symfony\Component\HttpFoundation\Response;

class RequestTimeLogger extends AbstractLogger
{
    private const string CHANNEL = 'request_times';

    protected static function getChannel(): string
    {
        return self::CHANNEL;
    }

    public function logRequestTime(Request $request, Response $response): void
    {
        $this::info('Request', self::getRequestData($request, $response));
    }

    private static function getRequestData(Request $request, Response $response): array
    {
        return [
            'response_code' => $response->getStatusCode(),
            'method' => $request->method(),
            'url' => $request->getRequestUri(),
            'request_time' => self::getRequestTime(),
            'ip' => $request->ip(),
            'datetime' => now()->format(SystemSettingsMap::DATETIME_FORMAT),
        ];
    }

    private static function getRequestTime(): string
    {
        return number_format(
            num: (microtime(true) - LARAVEL_START) * 1000,
            decimals: 3,
            thousands_separator: '',
        ).'ms';
    }
}
