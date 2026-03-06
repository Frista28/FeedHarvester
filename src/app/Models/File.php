<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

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
}
