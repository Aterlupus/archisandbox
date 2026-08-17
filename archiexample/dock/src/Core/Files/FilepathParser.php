<?php
declare(strict_types=1);

namespace Src\Core\Files;

use Stringable;

class FilepathParser
{
    public static function getFilename(Stringable|string $filepath): string
    {
        return pathinfo((string) $filepath, PATHINFO_FILENAME);
    }

    public static function getExtension(Stringable|string $filepath): string
    {
        return pathinfo((string) $filepath, PATHINFO_EXTENSION);
    }

    public static function getBasename(Stringable|string $filepath): string
    {
        return pathinfo((string) $filepath, PATHINFO_BASENAME);
    }

    public static function getDirname(Stringable|string $filepath): string
    {
        return pathinfo((string) $filepath, PATHINFO_DIRNAME);
    }

    public static function isFilename(Stringable|string $filepath): bool
    {
        return self::getBasename($filepath) === (string) $filepath;
    }

    public static function replaceExtension(Stringable|string $filepath, string $newExtension): string
    {
        if (self::isFilename($filepath)) {
            return self::getFilename($filepath) . '.' . $newExtension;
        } else {
            return self::getDirname($filepath) . '/' . self::getFilename($filepath) . '.' . $newExtension;
        }
    }
}
