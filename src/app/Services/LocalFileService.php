<?php

namespace App\Services;

use App\Exceptions\FileSystemException;
use App\Models\File;
use App\Services\Interfaces\StoreFileInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class LocalFileService implements StoreFileInterface
{
    public function store(UploadedFile $file): File
    {
        $disk = 'public';
        $directory = 'files';

        $path = $file->store($directory, $disk);

        if (!$path) {
            throw new FileSystemException("Не удалось сохранить файл на диск.");
        }

        try {
            return File::create([
                'disk' => $disk,
                'relative' => dirname($path),
                'filename' => basename($path),
                'filesize' => $file->getSize(),
                'ext' => $file->extension(),
            ]);
        } catch (\Exception $e) {
            Storage::disk($disk)->delete($path);

            throw $e;
        }
    }
}
