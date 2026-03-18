<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)
            ->where('is_active', true)
            ->first();

        if (!$setting) {
            return $default;
        }

        return $setting->typed_value;
    }

    public function getTypedValueAttribute(): mixed
    {
        return match ($this->type) {
            'boolean' => (bool)$this->value,
            'integer' => (int)$this->value,
            'float' => (float)$this->value,
            'json', 'array' => json_decode($this->value, true),
            default => $this->value,
        };
    }

    public static function toggle(string $key): bool
    {
        $setting = static::where('key', $key)->firstOrFail();
        return $setting->toggleBool();
    }

    public function toggleBool(): bool
    {
        if ($this->type !== 'boolean') {
            throw new \LogicException(
                "Невозможно переключить настройку '{$this->key}'. Её тип: '{$this->type}', ожидается 'boolean'.",
            );
        }

        $currentValue = $this->typed_value;

        $newValue = !$currentValue;

        $this->update([
            'value' => $newValue ? '1' : '0',
        ]);

        return $newValue;
    }
}
