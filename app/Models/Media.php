<?php

namespace App\Models;

use Database\Factories\MediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['type', 'outlet', 'date_label', 'title', 'url', 'image', 'image_width', 'image_height', 'image_alt', 'sort_order', 'is_active'])]
class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use HasFactory;

    /**
     * Coverage types offered in the admin form.
     *
     * @var list<string>
     */
    public const TYPES = ['Cover story', 'Interview', 'Profile', 'Feature', 'Podcast', 'Video'];

    protected $table = 'media';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'image_width' => 'integer',
            'image_height' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Media>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @param  Builder<Media>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * The story link: external URLs are kept as-is, local files (e.g. the magazine PDF) go through asset().
     */
    public function linkUrl(): string
    {
        return Str::startsWith($this->url, ['http://', 'https://']) ? $this->url : asset($this->url);
    }

    /**
     * The shape used by the press card, home page and structured data.
     *
     * @return array{id: int, type: string, outlet: string, date: string, title: string, url: string, image: string, imageWidth: int, imageHeight: int, imageAlt: string}
     */
    public function toCard(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'outlet' => $this->outlet,
            'date' => $this->date_label,
            'title' => $this->title,
            'url' => $this->linkUrl(),
            'image' => $this->image,
            'imageWidth' => $this->image_width,
            'imageHeight' => $this->image_height,
            'imageAlt' => $this->image_alt,
        ];
    }
}
