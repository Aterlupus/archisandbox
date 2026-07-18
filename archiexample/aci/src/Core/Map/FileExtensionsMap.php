<?php
declare(strict_types=1);

namespace Src\Core\Map;

use Src\Core\Files\FilepathParser;
use Src\Core\Map\Exception\InvalidMapKeyException;

class FileExtensionsMap extends AbstractConstantsMap
{
    const string JPG = 'jpg';
    const string JPEG = 'jpeg';
    const string PNG = 'png';
    const string GIF = 'gif';
    const string BMP = 'bmp';
    const string WBMP = 'wbmp';
    const string WEBP = 'webp';
    const string HEIC = 'heic';
    const string XBM = 'xbm';
    const string XPM = 'xpm';

    const string MP4 = 'mp4';
    const string MOV = 'mov';
    const string M4V = 'm4v';
    const string AVI = 'avi';
    const string WMV = 'wmv';
    const string FLV = 'flv';
    const string MKV = 'mkv';
    const string WEBM = 'webm';

    const string PDF = 'pdf';
    const string DOC = 'doc';
    const string DOCX = 'docx';
    const string TXT = 'txt';
    const string XLS = 'xls';
    const string XLSX = 'xlsx';

    /**
     * @throws InvalidMapKeyException
     */
    public static function isImageExtension(string $extension): bool
    {
        return self::isOneOf(
            strtolower($extension),
            self::getImageExtensions()
        );
    }

    /**
     * @throws InvalidMapKeyException
     */
    public static function isImageFile(string $filepath): bool
    {
        return self::isImageExtension(FilepathParser::getExtension($filepath));
    }

    /**
     * @throws InvalidMapKeyException
     */
    public static function isVideoExtension(string $extension): bool
    {
        return self::isOneOf(
            strtolower($extension),
            self::getVideoExtensions()
        );
    }

    public static function getImageExtensions(): array
    {
        return [
            self::JPG,
            self::JPEG,
            self::PNG,
            self::GIF,
            self::BMP,
            self::WBMP,
            self::WEBP,
            self::HEIC,
            self::XBM,
            self::XPM,
        ];
    }

    public static function getVideoExtensions(): array
    {
        return [
            self::MP4,
            self::MOV,
            self::M4V,
            self::AVI,
            self::WMV,
            self::FLV,
            self::MKV,
            self::WEBM,
        ];
    }

    public static function getCommonExtensions(): array
    {
        return [
            self::PDF,
            self::DOC,
            self::DOCX,
            self::TXT,
            self::XLS,
            self::XLSX,
        ];
    }
}
