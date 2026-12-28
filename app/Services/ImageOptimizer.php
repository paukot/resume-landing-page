<?php

namespace App\Services;

use GdImage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Prepares images uploaded in the admin for the public page.
 */
class ImageOptimizer
{
    /** Sharp enough to enlarge, still small enough to load quickly. */
    private const int MAX_WIDTH = 2200;

    private const int PREVIEW_WIDTH = 96;

    /**
     * Stores the upload as a WebP image and returns its path. A file that cannot be read as an image is kept as it is.
     */
    public function store(UploadedFile $file, string $directory): string
    {
        $image = $this->read((string) $file->get());

        if (! $image) {
            return (string) $file->store($directory, 'public');
        }

        $path = $directory.'/'.Str::ulid().'.webp';
        $this->disk()->put($path, $this->webp($image, self::MAX_WIDTH, 85));

        return $path;
    }

    /**
     * A tiny copy of a stored image as a data URI, to show blurred until the real one has loaded.
     */
    public function preview(string $path): ?string
    {
        $image = $this->read((string) $this->disk()->get($path));

        return $image
            ? 'data:image/webp;base64,'.base64_encode($this->webp($image, self::PREVIEW_WIDTH, 60))
            : null;
    }

    private function read(string $contents): ?GdImage
    {
        return function_exists('imagewebp') && $contents !== ''
            ? (@imagecreatefromstring($contents) ?: null)
            : null;
    }

    private function webp(GdImage $image, int $maxWidth, int $quality): string
    {
        imagepalettetotruecolor($image);

        if (imagesx($image) > $maxWidth) {
            $image = imagescale($image, $maxWidth, mode: IMG_BICUBIC) ?: $image;
        }

        imagesavealpha($image, true);
        ob_start();
        imagewebp($image, null, $quality);

        return (string) ob_get_clean();
    }

    private function disk(): Filesystem
    {
        return Storage::disk('public');
    }
}
