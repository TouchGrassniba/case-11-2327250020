<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class Uploads
{
    // Menyimpan file
    public static function store(
        UploadedFile $file,
        string $directory,
        string $disk
    ): string
    {
        $path = $file->store($directory, $disk);

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan file.');
        }

        return $path;
    }

    // Menghapus file
    public static function remove(
        ?string $path,
        string $disk
    ): void
    {
        if (!$path) {
            return;
        }

        try {
            if (!Storage::disk($disk)->delete($path)) {
                report(
                    new RuntimeException('Gagal menghapus file lama.')
                );
            }
        } catch (Throwable $e) {
            report($e);
        }
    }
}