<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Http\Response;

use Symfony\Component\HttpFoundation\Response;

class UnauthorizedResponse extends AbstractResponse
{
    protected function getResponseCode(mixed $data = null): int
    {
        return Response::HTTP_UNAUTHORIZED;
    }

    protected static function getDefaultResponseMessage(): array
    {
        return [
            'status' => 'error',
            'message' => 'Unauthorized',
        ];
    }
}
