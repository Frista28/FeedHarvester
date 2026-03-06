<?php

namespace App\Observers;

use App\Models\File;
use Illuminate\Support\Facades\Storage;

class FileObserver
{
    /**
     * Handle the File "deleted" event.
     */
    public function deleted(File $file): void
    {
        Storage::disk($file->disk)->delete($file->relative . '/' . $file->filename);
    }
}
