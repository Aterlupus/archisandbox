<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http;

use Src\Shared\Domain\Exception\DomainValidationException;
use Symfony\Component\HttpFoundation\Request;

final class JsonHttpBody
{
    /**
     * @param string[] $requiredFields
     *
     * @return array<string, mixed>
     */
    public static function require(Request $request, array $requiredFields): array
    {
        $body = json_decode($request->getContent() ?: '{}', true);
        if (!is_array($body)) {
            throw new DomainValidationException('Request body must be a JSON object.');
        }

        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $body)) {
                throw new DomainValidationException(sprintf('Missing required field "%s".', $field));
            }
        }

        return $body;
    }

    /**
     * @param array<string, mixed> $body
     *
     * @return array<int|string, mixed>
     */
    public static function requireArrayField(array $body, string $field): array
    {
        if (!is_array($body[$field])) {
            throw new DomainValidationException(sprintf('Field "%s" must be an array.', $field));
        }

        return $body[$field];
    }
}
