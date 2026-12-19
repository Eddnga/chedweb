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
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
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

    public static function url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        return preg_match('#^https?://#', $path) ? $path : asset($path);
    }
}
