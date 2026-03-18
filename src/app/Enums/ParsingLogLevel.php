<?php

namespace App\Enums;

enum ParsingLogLevel: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case ERROR = 'error';

    public function color(): string
    {
        return match ($this) {
            self::INFO => 'green',
            self::WARNING => 'yellow',
            self::ERROR => 'red',
        };
    }
}
