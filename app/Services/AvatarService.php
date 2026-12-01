<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\PngEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

/**
 * TFA7 — prepares an uploaded profile picture for display and stores it.
 *
 *   1. Intervention Image crops it to a centred 200 × 200 square thumbnail.
 *   2. Storage::disk('public') saves it under avatars/ with a random name.
 *   3. Only the resulting path (e.g. "avatars/9b1e….jpg") is returned,
 *      which is what the users.avatar column stores.
 */
class AvatarService
{
    public const SIZE = 200;

    private const DIRECTORY = 'avatars';

    public function store(UploadedFile $file): string
    {
        $image = ImageManager::usingDriver(Driver::class)
            ->decodePath($file->getRealPath())
            ->cover(self::SIZE, self::SIZE);

        // Keep PNG and WebP as they are (transparency); everything else becomes JPEG.
        [$encoded, $extension] = match ($file->getMimeType()) {
            'image/png' => [$image->encode(new PngEncoder), 'png'],
            'image/webp' => [$image->encode(new WebpEncoder(quality: 85)), 'webp'],
            default => [$image->encode(new JpegEncoder(quality: 85)), 'jpg'],
        };

        $path = self::DIRECTORY.'/'.Str::uuid().'.'.$extension;

        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    /**
     * Remove a previous avatar when it is replaced.
     */
    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
