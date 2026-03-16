<?php

namespace App\Services\Interfaces;

use Illuminate\Http\UploadedFile;
use App\Models\File;

interface StoreFileInterface
{
    public function store(UploadedFile $file): File;

    public function delete(File $file): void;
}
