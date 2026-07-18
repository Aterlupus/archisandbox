<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Http\Response;

use Illuminate\Validation\ValidationException;
use Src\Shared\Domain\Repository\Exception\InvalidSortingDirectionException;
use Symfony\Component\HttpFoundation\Response;

class BadRequestResponse extends AbstractResponse
{
    protected function getResponseCode(mixed $data = null): int
    {
        return Response::HTTP_BAD_REQUEST;
    }

    public static function createForFieldError(string $field, string $message): self
    {
        return new self(['errors' => [$field => [$message]]]);
    }

    public static function createFromValidationException(ValidationException $exception): self
    {
        return new self(['errors' => $exception->errors()]);
    }

    public static function createFromInvalidSortingDirectionException(InvalidSortingDirectionException $exception): self
    {
        return self::createForFieldError('sort', $exception->getMessage());
    }
}
