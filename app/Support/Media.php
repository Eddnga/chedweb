<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Photos uploaded in the admin. They go straight into public/uploads (no storage link needed on
 * shared hosting). Built-in pictures live in public/images and are never deleted.
 */
class Media
{
    public const RULE = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:6144'];

    public static function store(UploadedFile $file, string $folder): string
    {
        $folder = Str::slug($folder) ?: 'misc';
        $dir = public_path("uploads/{$folder}");
        File::ensureDirectoryExists($dir);
        // The name comes from what the file really is, never from what the sender called it
        $ext = strtolower((string) $file->guessExtension());
        $ext = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) ? $ext : 'jpg';
        $name = now()->format('Ymd') . '-' . Str::random(10) . '.' . $ext;
        $file->move($dir, $name);

        return "uploads/{$folder}/{$name}";
    }

    /** Store the new photo (if any) and remove the one it replaces */
    public static function replace(?UploadedFile $file, ?string $old, string $folder, bool $remove = false): ?string
    {
        if ($file) {
            self::delete($old);

            return self::store($file, $folder);
        }
        if ($remove) {
            self::delete($old);

            return null;
        }

        return $old;
    }

    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && ! str_contains($path, '..')) {
            File::delete(public_path($path));
        }
    }

    /**
     * A 1200×630 copy of a photo for link previews (WhatsApp, Facebook, LinkedIn, X).
     * Made once and kept in uploads/share; light enough for WhatsApp to show it.
     * Falls back to the photo itself if the server cannot resize images.
     */
    public static function share(?string $path): string
    {
        // Links elsewhere, and the share card that is already 1200×630, are used as they are
        if (! $path || preg_match('#^https?://#', $path) || $path === 'images/share-card.jpg') {
            return self::url($path);
        }
        $source = public_path($path);
        if (! is_file($source) || ! function_exists('imagecreatetruecolor')) {
            return self::url($path);
        }
        $target = 'uploads/share/' . substr(sha1($path . '|' . filemtime($source)), 0, 20) . '.jpg';
        if (is_file(public_path($target))) {
            return asset($target);
        }

        try {
            $img = @imagecreatefromstring((string) file_get_contents($source));
            if (! $img) {
                return self::url($path);
            }
            [$w, $h] = [imagesx($img), imagesy($img)];
            // Fill 1200×630, cutting the edges evenly (like object-fit: cover)
            $scale = max(1200 / $w, 630 / $h);
            $cw = (int) round(1200 / $scale);
            $ch = (int) round(630 / $scale);
            $out = imagecreatetruecolor(1200, 630);
            imagefill($out, 0, 0, imagecolorallocate($out, 6, 17, 42));
            imagecopyresampled($out, $img, 0, 0, (int) (($w - $cw) / 2), (int) (($h - $ch) / 2), 1200, 630, $cw, $ch);
            File::ensureDirectoryExists(public_path('uploads/share'));
            imageinterlace($out, true);
            imagejpeg($out, public_path($target), 84);
            imagedestroy($img);
            imagedestroy($out);

            return asset($target);
        } catch (\Throwable $e) {
            report($e);

            return self::url($path);
        }
    }

    public static function url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        return preg_match('#^https?://#', $path) ? $path : asset($path);
    }
}
