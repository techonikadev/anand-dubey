<?php

use App\Models\Media;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

new #[Layout('layouts::admin')] #[Title('Media')] class extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $status = 'all';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $type = 'Profile';

    public string $outlet = '';

    public string $dateLabel = '';

    public string $headline = '';

    public string $url = '';

    public string $imageAlt = '';

    public int $sortOrder = 0;

    public bool $isActive = true;

    /** @var UploadedFile|null */
    public $image = null;

    public ?string $currentImage = null;

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'status'], true)) {
            $this->resetPage();
        }
    }

    /**
     * @return LengthAwarePaginator<int, Media>
     */
    #[Computed]
    public function stories(): LengthAwarePaginator
    {
        return Media::query()
            ->when($this->search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('title', 'like', "%{$this->search}%")
                ->orWhere('outlet', 'like', "%{$this->search}%")))
            ->when($this->status === 'active', fn ($query) => $query->active())
            ->when($this->status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->ordered()
            ->paginate(15);
    }

    public function create(): void
    {
        $this->resetForm();
        $this->sortOrder = (int) Media::max('sort_order') + 1;
        $this->showModal = true;
    }

    public function edit(int $mediaId): void
    {
        $story = Media::findOrFail($mediaId);

        $this->resetForm();
        $this->editingId = $story->id;
        $this->type = $story->type;
        $this->outlet = $story->outlet;
        $this->dateLabel = $story->date_label;
        $this->headline = $story->title;
        $this->url = $story->url;
        $this->imageAlt = $story->image_alt;
        $this->sortOrder = $story->sort_order;
        $this->isActive = $story->is_active;
        $this->currentImage = $story->image;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'type' => ['required', Rule::in(Media::TYPES)],
            'outlet' => ['required', 'string', 'max:160'],
            'dateLabel' => ['required', 'string', 'max:60'],
            'headline' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:500'],
            'imageAlt' => ['required', 'string', 'max:255'],
            'sortOrder' => ['required', 'integer', 'min:0'],
            'isActive' => ['boolean'],
            'image' => [$this->editingId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $attributes = [
            'type' => $validated['type'],
            'outlet' => $validated['outlet'],
            'date_label' => $validated['dateLabel'],
            'title' => $validated['headline'],
            'url' => $validated['url'],
            'image_alt' => $validated['imageAlt'],
            'sort_order' => $validated['sortOrder'],
            'is_active' => $validated['isActive'],
        ];

        $story = $this->editingId ? Media::findOrFail($this->editingId) : new Media;

        if ($this->image) {
            [$width, $height] = getimagesize($this->image->getRealPath()) ?: [800, 600];

            $this->deleteUploadedImage($story->image);

            $attributes['image'] = 'storage/'.$this->image->store('media', 'public');
            $attributes['image_width'] = $width;
            $attributes['image_height'] = $height;
        }

        $story->fill($attributes)->save();

        $this->showModal = false;
        $this->resetForm();
        unset($this->stories);
    }

    public function toggleActive(int $mediaId): void
    {
        $story = Media::findOrFail($mediaId);
        $story->update(['is_active' => ! $story->is_active]);

        unset($this->stories);
    }

    public function delete(int $mediaId): void
    {
        $story = Media::findOrFail($mediaId);

        $this->deleteUploadedImage($story->image);
        $story->delete();

        unset($this->stories);
    }

    /**
     * Remove an image previously uploaded through the admin (seeded images in public/images are kept).
     */
    protected function deleteUploadedImage(?string $path): void
    {
        if ($path !== null && Str::startsWith($path, 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'type', 'outlet', 'dateLabel', 'headline', 'url', 'imageAlt', 'sortOrder', 'isActive', 'image', 'currentImage']);
        $this->resetValidation();
    }
};
