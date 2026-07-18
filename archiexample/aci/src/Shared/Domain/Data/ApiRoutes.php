<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Data;

class ApiRoutes
{
    // User

    const string USER = '/api/user';

    const string USER_PROFILE = '/api/user/profile';
    const string USER_PASSWORD = '/api/user/password';

    // Thesis

    const string THESES = '/api/thesis';
    const string THESIS = '/api/thesis/%s';

    // Argument

    const string ARGUMENTS = '/api/argument';
    const string ARGUMENT = '/api/argument/%s';

    // Auth

    const string REGISTER = '/api/auth/register';
    const string LOGIN = '/api/auth/login';
    const string CHECK = '/api/auth/check';
    const string REFRESH = '/api/auth/refresh';
    const string LOGOUT = '/api/auth/logout';
    const string UNAUTHORIZED = '/api/auth/unauthorized';

    const string FORGOT_PASSWORD = '/api/auth/forgot-password/send-email';
    const string PASSWORD_RESET = '/api/auth/forgot-password/form-redirect';
    const string RESET_PASSWORD = '/api/auth/forgot-password/reset';

    const string GOOGLE_CALLBACK = '/api/auth/google/callback';
    const string GOOGLE_REDIRECT = '/api/auth/google/redirect';

    const string FACEBOOK_CALLBACK = '/api/auth/facebook/callback';
    const string FACEBOOK_REDIRECT = '/api/auth/facebook/redirect';

    const string APPLE_CALLBACK = '/api/auth/apple/callback';
    const string APPLE_REDIRECT = '/api/auth/apple/redirect';

    // Admin

    const string ADMIN_USERS = '/api/admin/user/';
    const string ADMIN_USER = '/api/admin/user/%s';
}
