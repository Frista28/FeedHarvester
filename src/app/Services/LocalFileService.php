<?php

namespace App\Services;

use App\Models\File;
use App\Services\Interfaces\StoreFileInterface;
use Illuminate\Http\UploadedFile;

class LocalFileService implements StoreFileInterface
{
    public function store(UploadedFile $file): File
    {
        $disk = 'public';
        $directory = 'files';

        $path = $file->store($directory, $disk);

        return File::create([
            'disk' => $disk,
            'relative' => dirname($path),
            'filename' => basename($path),
            'filesize' => $file->getSize(),
            'ext' => $file->extension(),
        ]);
    }
}
