<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Facades\Storage;

/**
 * @property string $uuid
 * @property string $disk
 * @property string $relative
 * @property string $filename
 * @property int $filesize
 * @property string $ext
 */
class File extends Model
{
    use HasUuids;

    protected $fillable = [
        'disk',
        'relative',
        'filename',
        'filesize',
        'ext',
    ];

    // Авто генерация uuid
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getUrl(): string
    {
        $fullPath = $this->relative . '/' . $this->filename;

        return Storage::disk($this->disk)->url($fullPath);
    }
}
