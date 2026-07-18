<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Aws\Credentials;

use Aws\Credentials\CredentialProvider;

class AwsCredentialsProvider
{
    public static function getSSO(): ?callable
    {
        if (self::shouldSendCredentials()) {
            return CredentialProvider::sso(
                sprintf('profile %s', env('AWS_SSO_PROFILE'))
            );
        } else {
            return null;
        }
    }

    private static function shouldSendCredentials(): bool
    {
        return in_array(
            env('APP_ENV'),
            ['local', 'testing']
        );
    }
}
