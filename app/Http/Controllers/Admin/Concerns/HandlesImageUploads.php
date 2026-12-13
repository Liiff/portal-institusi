<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesImageUploads
{
    protected function uploadDisk(): string
    {
        return config('filesystems.default', 'public');
    }

    protected function storeImage(UploadedFile $file, string $directory): string
    {
        return $file->store('images/'.$directory, $this->uploadDisk());
    }

    protected function replaceImage(?string $currentPath, ?UploadedFile $newFile, string $directory): ?string
    {
        if ($newFile === null) {
            return $currentPath;
        }

        $this->deleteImage($currentPath);

        return $this->storeImage($newFile, $directory);
    }

    protected function deleteImage(?string $path): void
    {
        if (! empty($path)) {
            Storage::disk($this->uploadDisk())->delete($path);
        }
    }
}
