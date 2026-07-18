<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\File;

use GdImage;
use Src\Core\Files\FilepathParser;
use Src\Shared\Domain\File\Exception\InvalidImageFileException;

class WebpImageConverter
{
    /**
     * @throws InvalidImageFileException
     */
    public static function convertToWebP(
        string $source,
        string $destination
    ): string {
        $image = self::getImage($source);

        if (false === $image) {
            throw new InvalidImageFileException($source);
        }

        imagepalettetotruecolor($image);
        imagewebp($image, $destination, 100);
        imagedestroy($image);

        return $destination;
    }

    /**
     * @throws InvalidImageFileException
     */
    private static function getImage(string $source): GdImage|false
    {
        $info = @getimagesize($source);
        $mime = $info['mime'] ?? null;
        $mime ??= 'image/' . FilepathParser::getExtension($source);

        if ('image/heic' === $mime) {
            $source = self::convertSourceHeicToPng($source);
            $mime = 'image/png';
        }

        return match ($mime) {
            'image/png' => imagecreatefrompng($source),
            'image/avif' => imagecreatefromavif($source),
            'image/gif' => imagecreatefromgif($source),
            'image/jpeg' => imagecreatefromjpeg($source),
            'image/bmp' => imagecreatefrombmp($source),
            'image/vnd.wap.wbmp' => imagecreatefromwbmp($source),
            'image/webp' => imagecreatefromwebp($source),
            'image/xbm' => imagecreatefromxbm($source),
            'image/xpm' => imagecreatefromxpm($source),
            default => throw new InvalidImageFileException($source),
        };
    }

    private static function convertSourceHeicToPng(string $source): string
    {
        $tmpFile = '/tmp/' . uniqid() . '.png';
        exec(sprintf('convert %s %s', $source, $tmpFile));

        return $tmpFile;
    }
}
