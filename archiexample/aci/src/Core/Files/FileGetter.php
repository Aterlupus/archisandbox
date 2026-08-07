<?php
declare(strict_types=1);

namespace Src\Core\Files;

use JsonException;
use Src\Core\Json\JsonParser;

class FileGetter
{
    /**
     * @throws NoFileException
     */
    public static function getContents(string $path): string
    {
        self::assertFileExists($path);

        return file_get_contents($path);
    }

    /**
     * @throws NoFileException
     * @throws JsonException
     */
    public static function getJsonContents(string $path): array
    {
        $content = self::getContents($path);

        return JsonParser::decode($content);
    }

    public static function getExtension(string $filename): ?string
    {
        preg_match('/.*\.(.*)/', $filename, $matches);

        return $matches[1] ?? null;
    }

    public static function doesFileExist(string $path): bool
    {
        return file_exists($path);
    }

    /**
     * @throws NoFileException
     */
    public static function assertFileExists(string $path): void
    {
        if (false === self::doesFileExist($path)) {
            throw new NoFileException($path);
        }
    }

    /**
     * @throws NoFileException
     */
    public static function isDirectory(string $path): bool
    {
        self::assertFileExists($path);

        return is_dir($path);
    }

    public static function getFilesPaths(string $path, ?callable $matches = null): array
    {
        return self::scanDir($path, $matches);
    }

    private static function scanDir(string $dir, ?callable $matches = null): array
    {
        $matches ??= fn(string $filepath) => true;

        $result = [];
        foreach (scandir($dir) as $filename) {
            if ($filename[0] !== '.') {
                $filePath = $dir . '/' . $filename;
                if (is_dir($filePath)) {
                    foreach (self::scanDir($filePath) as $childFilename) {
                        $filepath = $filename . '/' . $childFilename;
                        if ($matches($filepath)) {
                            $result[] = $filepath;
                        }
                    }
                } else {
                    if ($matches($filename)) {
                        $result[] = $filename;
                    }
                }
            }
        }

        return $result;
    }
}
