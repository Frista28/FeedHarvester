<?php

namespace App\Models;

use App\Enums\ParsingLogLevel;
use Illuminate\Database\Eloquent\Model;

class ParsingLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'level',
        'message',
        'context',
        'created_at',
    ];

    protected $casts = [
        'context' => 'array',
        'level' => ParsingLogLevel::class,
        'created_at' => 'datetime',
    ];
}
