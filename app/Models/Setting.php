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
        'profiles' => 'Other profiles',
    ];

    /**
     * What each group does on the website, shown under its heading in the admin.
     *
     * @var array<string, string>
     */
    public const GROUP_HINTS = [
        'social' => 'Every URL here appears as an icon in the website footer and tells search engines and AI assistants these profiles belong to Anand.',
        'profiles' => 'Not shown on the website. URLs here (Wikidata, Wikipedia, Crunchbase, speaker pages…) are only given to search engines and AI assistants to confirm his identity.',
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
        return array_map(fn (array $row): ?string => $row['value'], self::rows());
    }

    /**
     * Filled settings in one group, in display order.
     *
     * @return list<array{key: string, label: string, value: string}>
     */
    public static function filledInGroup(string $group): array
    {
        return collect(self::rows())
            ->filter(fn (array $row): bool => $row['group'] === $group && filled($row['value']))
            ->map(fn (array $row, string $key): array => ['key' => $key, 'label' => $row['label'], 'value' => $row['value']])
            ->values()
            ->all();
    }

    /**
     * Every setting keyed by key, in display order, cached until a setting changes.
     *
     * @return array<string, array{value: string|null, label: string, group: string}>
     */
    protected static function rows(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn (): array => self::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['key', 'value', 'label', 'group'])
            ->mapWithKeys(fn (Setting $setting): array => [$setting->key => ['value' => $setting->value, 'label' => $setting->label, 'group' => $setting->group]])
            ->all());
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
