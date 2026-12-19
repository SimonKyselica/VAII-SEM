<?php

namespace App\Helpers;

use App\Configuration;
use Framework\Http\UploadedFile;

/**
 * Class ImageUpload
 * Checks uploaded images and stores them in public/uploads/.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Helpers
 */
class ImageUpload
{
    /** 2 MB, the same as upload_max_filesize in the PHP of our Docker image */
    public const MAX_SIZE = 2 * 1024 * 1024;

    /** Allowed types: what the file really contains => extension it is stored with. No SVG, it can contain scripts. */
    public const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Was a file chosen at all? An empty file input is sent too, only with the error "no file".
     */
    public static function isSent(?UploadedFile $file): bool
    {
        return $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
    }

    /**
     * @return string|null Error message for the user, null if the file is fine.
     */
    public static function validate(UploadedFile $file): ?string
    {
        if ($file->getError() === UPLOAD_ERR_INI_SIZE || $file->getSize() > self::MAX_SIZE) {
            return 'The image can have at most 2 MB.';
        }
        if (!$file->isOk()) {
            return 'The image could not be uploaded. Try it again.';
        }
        if (!array_key_exists(self::detectType($file), self::TYPES)) {
            return 'The image must be a JPG, PNG or WebP file.';
        }
        return null;
    }

    /**
     * Moves the file to public/uploads/ under a new random name.
     *
     * The original name is never used: it could overwrite another file or end with .php.
     *
     * @return string Name of the stored file.
     */
    public static function store(UploadedFile $file): string
    {
        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[self::detectType($file)];
        if (!is_dir(self::directory())) {
            mkdir(self::directory(), 0775, true);
        }
        if (!$file->store(self::directory() . $name)) {
            throw new \RuntimeException('The uploaded file could not be stored.');
        }
        return $name;
    }

    /**
     * Deletes a stored file. An empty name (no image) or a missing file is fine.
     */
    public static function delete(string $name): void
    {
        $path = self::directory() . $name;
        if ($name !== '' && is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Type according to the content of the file. UploadedFile::getType() is only what the browser claims.
     */
    private static function detectType(UploadedFile $file): string
    {
        return (string)mime_content_type($file->getFileTempPath());
    }

    private static function directory(): string
    {
        return dirname(__DIR__, 2) . '/public/' . Configuration::UPLOAD_DIR;
    }
}