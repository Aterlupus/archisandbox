<?php
declare(strict_types=1);

namespace Src\Core;

use DateTime;
use InvalidArgumentException;
use Src\Core\Map\FileExtensionsMap;
use Webmozart\Assert\Assert;

class Random
{
    private const int INT_MIN = -2147483648;
    private const int INT_MAX = 2147483647;

    private const array HTTP_METHODS = ['GET', 'POST', 'PUT', 'DELETE'];


    public static function chance(float $probability = 0.5): bool
    {
        if (0.0 >= $probability) {
            return false;
        } else if ($probability > 1.0) {
            throw new InvalidArgumentException(sprintf('Invalid probability: %f', $probability));
        } else {
            $length = (int) (1 / $probability) * 100;
            $randomPosition = self::getInteger(1, $length);

            return $randomPosition <= $probability * $length;
        }
    }

    public static function getInteger(int $min = self::INT_MIN, int $max = self::INT_MAX): int
    {
        return mt_rand($min, $max);
    }

    public static function getPositiveInteger(int $max = self::INT_MAX): int
    {
        return self::getInteger(1, $max);
    }

    public static function getString(int $length = 8, bool $alphanumeric = false): string
    {
        $x = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        if ($alphanumeric) {
            $x .= '0123456789';
        }

        return self::getStringFromCharacters($length, $x);
    }

    public static function getStringFromCharacters(int $length, string $characters): string
    {
        return substr(
            str_shuffle(str_repeat($characters, (int) ceil($length/strlen($characters)))),
            0,
            $length
        );
    }

    public static function getCharacter(bool $alphanumeric = false): string
    {
        return self::getString(1, $alphanumeric);
    }

    public static function getFilepath(?string $fileType = null): string
    {
        return '/tmp/' . self::getFilename($fileType);
    }

    public static function getFilename(?string $fileType = null): string
    {
        return self::getString() . '.' . self::getExtension($fileType);
    }

    public static function getExtension(?string $fileType = null): string
    {
        return self::getArrayElement(
            self::getAvailableExtensions($fileType)
        );
    }

    private static function getAvailableExtensions(?string $fileType = null): array
    {
        return match($fileType) {
            'common' => FileExtensionsMap::getCommonExtensions(),
            'image' => FileExtensionsMap::getImageExtensions(),
            'video' => FileExtensionsMap::getVideoExtensions(),
            default => FileExtensionsMap::getValues(),
        };
    }

    public static function getDigit(): string
    {
        return (string) self::getInteger(0, 9);
    }

    public static function getWord(int $length = 8): string
    {
        $vowels = ['a', 'e', 'i', 'o', 'u', 'y'];
        $consonants = ['b', 'c', 'd', 'f', 'g', 'h', 'j', 'k', 'l', 'm', 'n', 'p', 'r', 's', 't', 'w', 'z'];

        $word = '';
        foreach (self::getPhoneSequence($length) as $phone) {
            $word .= $phone ? $vowels[array_rand($vowels)] : $consonants[array_rand($consonants)];
        }

        return $word;
    }

    public static function getEmail(): string
    {
        return sprintf('%s@%s.pl', self::getWord(12), self::getWord(2));
    }

    public static function getPastDate(?DateTime $latestDate = null): DateTime
    {
        if (null !== $latestDate) {
            $latestTimestamp = $latestDate->getTimestamp();
        } else {
            $latestTimestamp = time();
        }

        $randomTimestamp = self::getPositiveInteger($latestTimestamp);

        return (new DateTime())->setTimestamp($randomTimestamp);
    }

    public static function getHttpMethod(): string
    {
        return self::getArrayElement(self::HTTP_METHODS);
    }

    public static function getArrayElement(array $elements): mixed
    {
        $index = mt_rand(0, count($elements) - 1);
        return $elements[$index];
    }

    public static function getElementKey($collection): string|int
    {
        $size = count($collection);
        $index = self::getPositiveInteger($size) - 1;

        return array_keys($collection)[$index];
    }

    public static function getElements(array $collection, int $count): array
    {
        Assert::greaterThanEq(count($collection), $count);

        $elements = [];
        while (count($elements) < $count) {
            $key = self::getElementKey($collection);

            if (array_key_exists($key, $collection)) {
                $elements[] = $collection[$key];
                unset($collection[$key]);
            }
        }

        return $elements;
    }

    /*
     * Helpers
     */

    private static function getPhoneSequence(int $length = 8): array //Phone - as in "consonants" and "vowels"
    {
        $s = [];
        $follows = 1;

        $lastValue = self::chance();
        $s[] = $lastValue;

        while (count($s) < $length) {
            $previousValue = $lastValue;

            if ($previousValue) {
                $lastValue = false;
            } else {
                $lastValue = self::chance(self::nthChance($follows));
            }

            if ($previousValue == $lastValue) {
                $follows++;
            } else {
                $follows = 1;
            }

            $s[] = $lastValue;
        }

        return $s;
    }

    private static function nthChance(int $n): float
    {
        return 1.0 - pow(0.5, $n);
    }
}
