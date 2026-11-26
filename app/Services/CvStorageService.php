<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvStorageService
{
    public const DISK = 'cv';

    public const DIRECTORY = 'curriculums';

    /**
     * Guarda o ficheiro num disco privado e devolve o caminho relativo.
     */
    public function store(UploadedFile $file): string
    {
        return $file->store(self::DIRECTORY, self::DISK);
    }

    public function delete(?string $path): void
    {
        if ($path !== null && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public function exists(?string $path): bool
    {
        return $path !== null && Storage::disk(self::DISK)->exists($path);
    }

    public function absolutePath(string $path): string
    {
        return Storage::disk(self::DISK)->path($path);
    }

    public function download(string $path, string $fileName): StreamedResponse
    {
        return Storage::disk(self::DISK)->download($path, $fileName, [
            'Content-Disposition' => 'attachment; filename="'.$this->safeFileName($fileName).'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    private function safeFileName(string $fileName): string
    {
        $clean = str_replace(['"', "\r", "\n", '\\', '/'], '-', $fileName);

        return mb_substr($clean, 0, 180);
    }
}
