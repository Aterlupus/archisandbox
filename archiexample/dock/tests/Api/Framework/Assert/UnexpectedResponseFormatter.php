<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert;

use App\Tests\Api\Framework\Act\ApiResult;
use App\Tests\Api\Framework\Assert\Formatting\ErrorPayloadFormatter;
use App\Tests\Api\Framework\Assert\Formatting\ResponseBodyTruncator;
use JsonException;

final class UnexpectedResponseFormatter
{
    public static function format(ApiResult $result): string
    {
        $body = $result->getRawBody();

        if ($body === '') {
            return 'Response body is empty.';
        }

        try {
            $decoded = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return ResponseBodyTruncator::truncate("Response body (non-JSON):\n".$body);
        }

        if (!is_array($decoded)) {
            return ResponseBodyTruncator::truncate("Response body:\n".$body);
        }

        $lines = ErrorPayloadFormatter::formatLines($decoded);

        if ($lines === []) {
            return ResponseBodyTruncator::truncate("Response body (JSON):\n".json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        return implode("\n", $lines);
    }
}
