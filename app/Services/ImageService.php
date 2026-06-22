<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function store(?UploadedFile $file, string $directory, ?string $existingPath = null): ?string
    {
        if (! $file) {
            return $existingPath;
        }

        if ($existingPath) {
            $this->delete($existingPath);
        }

        $filename = Str::uuid()->toString().'.'.$file->guessExtension();
        $path = $file->storeAs($directory, $filename, 'public');

        $fullPath = Storage::disk('public')->path($path);
        $this->optimize($fullPath);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    public function optimize(string $absolutePath): void
    {
        if (! extension_loaded('gd') || ! file_exists($absolutePath)) {
            return;
        }

        $info = getimagesize($absolutePath);
        if (! $info) {
            return;
        }

        [$width, $height, $type] = $info;
        $max = 1800;

        if ($width <= $max && $height <= $max) {
            return;
        }

        $ratio = min($max / $width, $max / $height);
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $source = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($absolutePath),
            IMAGETYPE_PNG => imagecreatefrompng($absolutePath),
            IMAGETYPE_WEBP => imagecreatefromwebp($absolutePath),
            default => null,
        };

        if (! $source) {
            return;
        }

        $target = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagecopyresampled($target, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        match ($type) {
            IMAGETYPE_JPEG => imagejpeg($target, $absolutePath, 82),
            IMAGETYPE_PNG => imagepng($target, $absolutePath, 6),
            IMAGETYPE_WEBP => imagewebp($target, $absolutePath, 82),
            default => null,
        };

        imagedestroy($source);
        imagedestroy($target);
    }
}
