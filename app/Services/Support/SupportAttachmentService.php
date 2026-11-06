<?php

namespace App\Services\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Imagick;

class SupportAttachmentService
{
    public function storeImage(UploadedFile $file): array
    {
        $this->assertValidImage($file);

        $relativeDir = 'support/attachments/' . now()->format('Y/m');
        $absoluteDir = storage_path('app/' . $relativeDir);

        if (!File::exists($absoluteDir)) {
            File::makeDirectory($absoluteDir, 0755, true);
        }

        $sourcePath = $file->getRealPath();
        $image = new Imagick($sourcePath);
        $image->pingImage($sourcePath);

        if ($image->getNumberImages() > 1) {
            $image->setIteratorIndex(0);
        }

        $image->autoOrient();
        $image->stripImage();

        $width = $image->getImageWidth();
        $height = $image->getImageHeight();

        if ($width > 5000 || $height > 5000) {
            throw new \RuntimeException('Image dimensions are too large.');
        }

        if ($width > 1600 || $height > 1600) {
            $image->thumbnailImage(1600, 1600, true);
        }

        $mime = $file->getMimeType();
        $isWebpSupported = in_array('WEBP', $image->queryFormats('WEBP'), true);
        $outputExtension = $isWebpSupported && in_array($mime, ['image/jpeg', 'image/png', 'image/jpg'], true)
            ? 'webp'
            : strtolower($file->getClientOriginalExtension() ?: 'jpg');

        if ($outputExtension === 'jpg') {
            $outputExtension = 'jpeg';
        }

        $image->setImageCompressionQuality(82);
        $image->setImageFormat($outputExtension);

        $safeName = (string) Str::uuid() . '.' . $outputExtension;
        $absolutePath = $absoluteDir . DIRECTORY_SEPARATOR . $safeName;
        $image->writeImage($absolutePath);
        $image->clear();
        $image->destroy();

        return [
            'disk' => 'local',
            'path' => $relativeDir . '/' . $safeName,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $mime,
            'extension' => $outputExtension,
            'size' => filesize($absolutePath) ?: 0,
            'width' => $width,
            'height' => $height,
            'sha1' => sha1_file($absolutePath) ?: null,
        ];
    }

    protected function assertValidImage(UploadedFile $file): void
    {
        if (!$file->isValid()) {
            throw new \RuntimeException('Invalid upload.');
        }

        $allowedMime = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowedMime, true)) {
            throw new \RuntimeException('Unsupported image type.');
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array(strtolower($file->getClientOriginalExtension()), $allowedExt, true)) {
            throw new \RuntimeException('Unsupported file extension.');
        }

        if ($file->getSize() > 10 * 1024 * 1024) {
            throw new \RuntimeException('Attachment is too large.');
        }
    }
}
