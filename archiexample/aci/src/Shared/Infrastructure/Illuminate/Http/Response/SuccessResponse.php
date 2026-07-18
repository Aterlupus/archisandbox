<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Http\Response;

use Symfony\Component\HttpFoundation\Response;

class SuccessResponse extends AbstractResponse
{
    protected function getResponseCode(mixed $data = null): int
    {
        return null !== $data ? Response::HTTP_OK : Response::HTTP_NO_CONTENT;
    }
}
