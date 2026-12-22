<?php

namespace App\Support;

class ProductMedia
{
    /**
     * @var list<string>
     */
    public const IMAGE_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    /**
     * @var list<string>
     */
    public const VIDEO_MIMES = [
        'video/mp4',
        'video/webm',
        'video/quicktime',
    ];

    /**
     * @var list<string>
     */
    public const IMAGE_EXTENSIONS = [
        'jpg',
        'jpeg',
        'png',
        'webp',
        'gif',
    ];

    /**
     * @var list<string>
     */
    public const VIDEO_EXTENSIONS = [
        'mp4',
        'webm',
        'mov',
    ];

    public const IMAGE_MAX_KILOBYTES = 5120;

    public const VIDEO_MAX_KILOBYTES = 51200;

    /**
     * @return list<string>
     */
    public static function allMimes(): array
    {
        return [...self::IMAGE_MIMES, ...self::VIDEO_MIMES];
    }

    /**
     * @return list<string>
     */
    public static function allExtensions(): array
    {
        return [...self::IMAGE_EXTENSIONS, ...self::VIDEO_EXTENSIONS];
    }

    public static function isVideoPath(string $path): bool
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return in_array($extension, self::VIDEO_EXTENSIONS, true);
    }

    public static function isImagePath(string $path): bool
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return in_array($extension, self::IMAGE_EXTENSIONS, true);
    }

    /**
     * @return 'image'|'video'
     */
    public static function typeFromPath(string $path): string
    {
        return self::isVideoPath($path) ? 'video' : 'image';
    }
}
