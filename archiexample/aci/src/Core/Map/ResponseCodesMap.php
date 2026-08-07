<?php
declare(strict_types=1);

namespace Src\Core\Map;

class ResponseCodesMap extends AbstractConstantsMap
{
    const array INFORMATIONAL = [
        100, // Continue
        101, // Switching Protocols
        102, // Processing
        103, // Early Hints
    ];

    const array SUCCESS = [
        200, // OK
        201, // Created
        202, // Accepted
        203, // Non-Authoritative Information
        204, // No Content
        205, // Reset Content
        206, // Partial Content
        207, // Multi-Status
        208, // Already Reported
        226, // IM Used
    ];

    const array REDIRECTION = [
        300, // Multiple Choices
        301, // Moved Permanently
        302, // Found
        303, // See Other
        304, // Not Modified
        305, // Use Proxy
        306, // (Unused)
        307, // Temporary Redirect
        308, // Permanent Redirect
    ];

    const array CLIENT_ERRORS = [
        400, // Bad Request
        401, // Unauthorized
        402, // Payment Required
        403, // Forbidden
        404, // Not Found
        405, // Method Not Allowed
        406, // Not Acceptable
        407, // Proxy Authentication Required
        408, // Request Timeout
        409, // Conflict
        410, // Gone
        411, // Length Required
        412, // Precondition Failed
        413, // Content Too Large
        414, // URI Too Long
        415, // Unsupported Media Type
        416, // Range Not Satisfiable
        417, // Expectation Failed
        418, // (Unused)
        421, // Misdirected Request
        422, // Unprocessable Content
        423, // Locked
        424, // Failed Dependency
        425, // Too Early
        426, // Upgrade Required
        428, // Precondition Required
        429, // Too Many Requests
        431, // Request Header Fields Too Large
        451, // Unavailable For Legal Reasons
    ];

    const array SERVER_ERRORS = [
        500, // Internal Server Error
        501, // Not Implemented
        502, // Bad Gateway
        503, // Service Unavailable
        504, // Gateway Timeout
        505, // HTTP Version Not Supported
        506, // Variant Also Negotiates
        507, // Insufficient Storage
        508, // Loop Detected
        510, // Not Extended
        511, // Network Authentication Required
    ];

    public static function isInformational(int $code): bool
    {
        return in_array($code, self::INFORMATIONAL);
    }

    public static function isSuccess(int $code): bool
    {
        return in_array($code, self::SUCCESS);
    }

    public static function isRedirection(int $code): bool
    {
        return in_array($code, self::REDIRECTION);
    }

    public static function isClientError(int $code): bool
    {
        return in_array($code, self::CLIENT_ERRORS);
    }

    public static function isServerError(int $code): bool
    {
        return in_array($code, self::SERVER_ERRORS);
    }
}
