<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Support;

class DotEnv
{
    public static function getAdminUsername(): ?string
    {
        return env('ADMIN_USERNAME');
    }

    public static function getAdminPassword(): ?string
    {
        return env('ADMIN_PASSWORD');
    }
}
