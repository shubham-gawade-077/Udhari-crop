<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait FileUploadTrait
{
    /**
     * Upload a file to the given disk and path.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string $disk
     * @return string Path of uploaded file
     */
    public function uploadFile(UploadedFile $file, string $directory = '', string $disk = 'public'): string
    {
        return $file->store($directory, $disk);
    }

    /**
     * Delete a file from the given disk.
     *
     * @param string $filePath
     * @param string $disk
     * @return bool
     */
    public function deleteFile(string $filePath, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->delete($filePath);
    }
}
