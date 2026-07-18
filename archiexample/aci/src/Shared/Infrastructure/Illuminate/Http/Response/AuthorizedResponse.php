<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Http\Response;

use DateTimeImmutable;
use Src\Shared\Domain\Data\SystemSettingsMap;
use Src\User\Application\Response\UserResponse;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Token;

class AuthorizedResponse extends AbstractResponse
{
    public function __construct(
        UserResponse $userResponse,
        string $tokenString,
        string $message,
        private readonly bool $hasCreated = false,
    ) {
        $token = new Token($tokenString);
        $payload = JWTAuth::decode($token);
        $expirationTimestamp = $payload->get('exp');
        $expirationDateTime = DateTimeImmutable::createFromFormat('U', (string) $expirationTimestamp);

        parent::__construct([
            'status' => 'success',
            'message' => $message,
            'user' => $userResponse,
            'authorisation' => [
                'token' => $tokenString,
                'type' => 'bearer',
                'expirationTimestamp' => $expirationTimestamp,
                'expirationDate' => $expirationDateTime->format(SystemSettingsMap::DATETIME_FORMAT),
            ]
        ]);
    }

    protected function getResponseCode(mixed $data = null): int
    {
        return $this->hasCreated ? Response::HTTP_CREATED : Response::HTTP_OK;
    }
}
