<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

if (method_exists(Dotenv::class, 'bootEnv')) {
    // PHPUnit sets APP_ENV via putenv() before bootstrap, but Dotenv only reads
    // $_SERVER/$_ENV — sync first so .env.test (and other env files) load.
    $appEnv = getenv('APP_ENV');
    if (is_string($appEnv) && $appEnv !== '') {
        $_SERVER['APP_ENV'] = $_ENV['APP_ENV'] = $appEnv;
    }

    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
}

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}
