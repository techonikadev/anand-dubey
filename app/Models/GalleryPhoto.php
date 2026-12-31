<?php

namespace App\Models;

use Database\Factories\GalleryPhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['image', 'alt', 'caption', 'album', 'show_on_home', 'sort_order', 'is_active'])]
class GalleryPhoto extends Model
{
    /** @use HasFactory<GalleryPhotoFactory> */
    use HasFactory;

    /**
     * Gallery albums, keyed by stored value.
     *
     * @var array<string, string>
     */
    public const ALBUMS = [
        'events' => 'Speaking & events',
        'industry' => 'Laundry industry',
        'iim' => 'IIM Udaipur',
        'factory' => 'Factory visits',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'show_on_home' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<GalleryPhoto>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @param  Builder<GalleryPhoto>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    public function albumLabel(): string
    {
        return self::ALBUMS[$this->album] ?? ucfirst($this->album);
    }

    /**
     * The shape used by the gallery page and home carousel.
     *
     * @return array{id: int, src: string, alt: string, caption: string, album: string}
     */
    public function toCard(): array
    {
        return [
            'id' => $this->id,
            'src' => $this->image,
            'alt' => $this->alt,
            'caption' => $this->caption,
            'album' => $this->album,
        ];
    }
}
