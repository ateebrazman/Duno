<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminImageUploader
{
    public static function resolveImage(?UploadedFile $file, ?string $selected, string $folder, string $slugHint, string $fallback = 'hero-still.webp'): string
    {
        if ($file instanceof UploadedFile && $file->isValid()) {
            $dir = public_path("assets/images/uploads/{$folder}");
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'webp');
            $safeName = Str::slug($slugHint ?: 'media').'-'.Str::lower(Str::random(6)).'.'.$ext;
            $file->move($dir, $safeName);

            return "uploads/{$folder}/{$safeName}";
        }

        $candidate = ltrim(str_replace(['..', '\\'], ['', '/'], trim((string) $selected)), '/');

        return $candidate !== '' ? $candidate : $fallback;
    }

    /**
     * @return list<string>
     */
    public static function linesToArray(?string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines), static fn (string $s): bool => $s !== ''));
    }

    /**
     * @return list<string>
     */
    public static function commaToArray(?string $raw): array
    {
        $parts = explode(',', (string) $raw);

        return array_values(array_filter(array_map('trim', $parts), static fn (string $s): bool => $s !== ''));
    }

    /**
     * @return list<string>
     */
    public static function paragraphsToArray(?string $raw): array
    {
        $chunks = preg_split('/\r\n\s*\r\n|\n\s*\n|\r\s*\r/', trim((string) $raw)) ?: [];
        $clean = array_values(array_filter(array_map(static fn (string $p): string => trim(preg_replace('/\s+/', ' ', $p) ?? ''), $chunks), static fn (string $p): bool => $p !== ''));

        return $clean !== [] ? $clean : self::linesToArray($raw);
    }

    public static function ensureCmsActive(): void
    {
        DB::table('cms_meta')->updateOrInsert(
            ['key' => 'cms_seeded'],
            ['value' => now()->toIso8601String(), 'created_at' => now(), 'updated_at' => now()]
        );
    }
}
