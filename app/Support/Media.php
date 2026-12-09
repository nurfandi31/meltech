<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    /**
     * Store an uploaded file on the public disk and return its relative path.
     */
    public static function store(?UploadedFile $file, string $directory, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $name = $name !== '' ? $name : 'file';
        $extension = self::safeExtension($file);
        $filename = $name.'-'.Str::lower(Str::random(8)).'.'.$extension;

        $newPath = $file->storeAs($directory, $filename, 'public');

        // Hapus berkas lama hanya setelah berkas baru berhasil disimpan.
        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return $newPath;
    }

    /**
     * Gunakan ekstensi yang aman dan dikenal; jangan percaya ekstensi dari klien.
     */
    protected static function safeExtension(UploadedFile $file): string
    {
        $allowed = [
            'jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'svg', 'avif', 'ico',
            'mp4', 'webm', 'ogg', 'ogv', 'mov', 'm4v',
            'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
        ];

        $extension = Str::lower((string) $file->getClientOriginalExtension());

        if (in_array($extension, $allowed, true)) {
            return $extension;
        }

        $guessed = Str::lower((string) $file->guessExtension());

        return in_array($guessed, $allowed, true) ? $guessed : 'bin';
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
