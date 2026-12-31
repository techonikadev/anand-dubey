<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value', 'label', 'group', 'type', 'sort_order'])]
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    public const CACHE_KEY = 'settings.values';

    /**
     * Setting groups shown in the admin, keyed by stored value.
     *
     * @var array<string, string>
     */
    public const GROUPS = [
        'general' => 'General',
        'contact' => 'Contact',
        'social' => 'Social media',
    ];

    /**
     * Input types offered for a setting's value, keyed by stored value.
     *
     * @var array<string, string>
     */
    public const TYPES = [
        'text' => 'Text',
        'textarea' => 'Long text',
        'email' => 'Email',
        'url' => 'URL',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::flushCache());
        static::deleted(fn () => self::flushCache());
    }

    /**
     * Read a setting's value by key; empty values fall back to the default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $value = self::values()[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    /**
     * Every setting as key => value, cached until a setting changes.
     *
     * @return array<string, string|null>
     */
    public static function values(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn (): array => self::query()->pluck('value', 'key')->all());
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function groupLabel(): string
    {
        return self::GROUPS[$this->group] ?? ucfirst($this->group);
    }
}
