<?php
namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImageService
{
    public function store(
        UploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $quality = 85
    ): string {

        if (! function_exists('imagewebp')) {
            throw new RuntimeException('PHP GD WebP support is unavailable.');
        }

        $source = imagecreatefromstring(
            file_get_contents($file->getRealPath())
        );

        if (! $source) {
            throw new RuntimeException('Unable to read uploaded image.');
        }

        try {
            $source = $this->correctOrientation($source, $file);

            $width  = imagesx($source);
            $height = imagesy($source);

            if (
                $width < 1 ||
                $height < 1 ||
                $width > 6000 ||
                $height > 6000
            ) {
                throw new RuntimeException('Image dimensions are not supported.');
            }

            $output = imagecreatetruecolor($width, $height);

            imagealphablending($output, false);
            imagesavealpha($output, true);

            $transparent = imagecolorallocatealpha(
                $output, 0, 0, 0, 127
            );

            imagefill($output, 0, 0, $transparent);

            imagecopy(
                $output,
                $source,
                0, 0, 0, 0,
                $width,
                $height
            );

            ob_start();

            $success = imagewebp(
                $output,
                null,
                max(0, min(100, $quality))
            );

            $content = ob_get_clean();

            if (! $success || ! $content) {
                throw new RuntimeException('WebP conversion failed.');
            }

            $path = trim($directory, '/') . '/'
            . Str::uuid() . '.webp';

            Storage::disk($disk)->put($path, $content);

            return $path;

        } finally {
            imagedestroy($source);

            if (isset($output)) {
                imagedestroy($output);
            }
        }
    }

    private function correctOrientation(
        \GdImage $image,
        UploadedFile $file
    ): \GdImage {

        if (! function_exists('exif_read_data')) {
            return $image;
        }

        if (! in_array(strtolower($file->getClientOriginalExtension()), ['jpg', 'jpeg'])) {
            return $image;
        }

        $exif = @exif_read_data($file->getRealPath());

        $orientation = $exif['Orientation'] ?? 1;

        $rotation = match ($orientation) {
            3       => 180,
            6       => -90,
            8       => 90,
            default => 0,
        };

        if ($rotation === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $rotation, 0);

        if ($rotated === false) {
            return $image;
        }

        imagedestroy($image);

        return $rotated;
    }

    public function delete(?string $path, string $disk = 'public'): void
    {
        if ($path) {
            Storage::disk($disk)->delete($path);
        }
    }
}
