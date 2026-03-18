<?php

namespace App\Services;

use App\Enums\ParsingLogLevel;
use App\Models\ParsingLog;

class ParserLogger
{
    public function info(string $message, array $context = []): void
    {
        $this->log(ParsingLogLevel::INFO, $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log(ParsingLogLevel::WARNING, $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->log(ParsingLogLevel::ERROR, $message, $context);
    }

    private function log(
        ParsingLogLevel $level,
        string $message,
        array $context = [],
    ): void {
        ParsingLog::create([
            'level' => $level,
            'message' => $message,
            'context' => $context,
            'created_at' => now(),
        ]);
    }
}
