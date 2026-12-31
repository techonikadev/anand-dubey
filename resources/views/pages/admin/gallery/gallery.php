<?php

use App\Models\GalleryPhoto;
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

new #[Layout('layouts::admin')] #[Title('Gallery')] class extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(except: '')]
    public string $album = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $caption = '';

    public string $alt = '';

    public string $photoAlbum = 'events';

    public int $sortOrder = 0;

    public bool $showOnHome = false;

    public bool $isActive = true;

    /** @var UploadedFile|null */
    public $image = null;

    public ?string $currentImage = null;

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'status', 'album'], true)) {
            $this->resetPage();
        }
    }

    /**
     * @return LengthAwarePaginator<int, GalleryPhoto>
     */
    #[Computed]
    public function photos(): LengthAwarePaginator
    {
        return GalleryPhoto::query()
            ->when($this->search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('caption', 'like', "%{$this->search}%")
                ->orWhere('alt', 'like', "%{$this->search}%")))
            ->when($this->status === 'active', fn ($query) => $query->active())
            ->when($this->status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when(array_key_exists($this->album, GalleryPhoto::ALBUMS), fn ($query) => $query->where('album', $this->album))
            ->ordered()
            ->paginate(24);
    }

    public function create(): void
    {
        $this->resetForm();
        $this->sortOrder = (int) GalleryPhoto::max('sort_order') + 1;
        $this->showModal = true;
    }

    public function edit(int $photoId): void
    {
        $photo = GalleryPhoto::findOrFail($photoId);

        $this->resetForm();
        $this->editingId = $photo->id;
        $this->caption = $photo->caption;
        $this->alt = $photo->alt;
        $this->photoAlbum = $photo->album;
        $this->sortOrder = $photo->sort_order;
        $this->showOnHome = $photo->show_on_home;
        $this->isActive = $photo->is_active;
        $this->currentImage = $photo->image;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'caption' => ['required', 'string', 'max:160'],
            'alt' => ['required', 'string', 'max:255'],
            'photoAlbum' => ['required', Rule::in(array_keys(GalleryPhoto::ALBUMS))],
            'sortOrder' => ['required', 'integer', 'min:0'],
            'showOnHome' => ['boolean'],
            'isActive' => ['boolean'],
            'image' => [$this->editingId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $attributes = [
            'caption' => $validated['caption'],
            'alt' => $validated['alt'],
            'album' => $validated['photoAlbum'],
            'sort_order' => $validated['sortOrder'],
            'show_on_home' => $validated['showOnHome'],
            'is_active' => $validated['isActive'],
        ];

        $photo = $this->editingId ? GalleryPhoto::findOrFail($this->editingId) : new GalleryPhoto;

        if ($this->image) {
            $this->deleteUploadedImage($photo->image);

            $attributes['image'] = 'storage/'.$this->image->store('gallery', 'public');
        }

        $photo->fill($attributes)->save();

        $this->showModal = false;
        $this->resetForm();
        unset($this->photos);
    }

    public function toggleActive(int $photoId): void
    {
        $photo = GalleryPhoto::findOrFail($photoId);
        $photo->update(['is_active' => ! $photo->is_active]);

        unset($this->photos);
    }

    public function toggleHome(int $photoId): void
    {
        $photo = GalleryPhoto::findOrFail($photoId);
        $photo->update(['show_on_home' => ! $photo->show_on_home]);

        unset($this->photos);
    }

    public function delete(int $photoId): void
    {
        $photo = GalleryPhoto::findOrFail($photoId);

        $this->deleteUploadedImage($photo->image);
        $photo->delete();

        unset($this->photos);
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
        $this->reset(['editingId', 'caption', 'alt', 'photoAlbum', 'sortOrder', 'showOnHome', 'isActive', 'image', 'currentImage']);
        $this->resetValidation();
    }
};
