<?php

namespace App\Services;

use App\Exceptions\DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    /**
     * Validate actual MIME type and re-encode via GD to strip EXIF metadata & payloads.
     */
    public function storeSanitizedImage(UploadedFile $file, string $directory): string
    {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            throw new DomainException('File gambar tidak valid.', 422, 'INVALID_IMAGE');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($realPath);
        if (! in_array($detectedMime, self::ALLOWED_MIMES, true)) {
            throw new DomainException(
                'Format file wajib berupa gambar JPG, PNG, atau WEBP asli.',
                422,
                'INVALID_IMAGE_MIME',
                ['file' => ['Format gambar tidak didukung.']],
            );
        }

        $rawBytes = file_get_contents($realPath);
        if ($rawBytes === false) {
            throw new DomainException('Gagal membaca file gambar.', 422, 'IMAGE_READ_FAILED');
        }

        $gdImage = @imagecreatefromstring($rawBytes);
        if (! $gdImage) {
            throw new DomainException('Konten file bukan gambar yang valid.', 422, 'CORRUPT_IMAGE');
        }

        try {
            $sanitizedBytes = $this->reencodeCleanJpeg($gdImage);
        } finally {
            imagedestroy($gdImage);
        }

        $filename = trim($directory, '/').'/'.Str::uuid()->toString().'.jpg';
        Storage::disk('public')->put($filename, $sanitizedBytes);

        return $filename;
    }

    private function reencodeCleanJpeg(\GdImage $source): string
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $canvas = imagecreatetruecolor($width, $height);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, $width, $height, $white);
        imagecopy($canvas, $source, 0, 0, 0, 0, $width, $height);

        ob_start();
        imagejpeg($canvas, null, 88);
        $bytes = ob_get_clean();
        imagedestroy($canvas);

        if ($bytes === false || $bytes === '') {
            throw new DomainException('Gagal memproses ulang gambar.', 422, 'IMAGE_PROCESS_FAILED');
        }

        return $bytes;
    }
}
