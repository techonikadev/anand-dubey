<div class="space-y-6">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 md:flex-row md:items-center">
        <div class="relative flex-1">
            <svg class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-stone" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" /></svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search captions…" class="input bg-white py-2.5 pl-10" aria-label="Search photos">
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="inline-flex rounded-md border border-border bg-white p-1" role="group" aria-label="Filter by status">
                @foreach (['all' => 'All', 'active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                    <button type="button" wire:click="$set('status', '{{ $value }}')" wire:key="status-{{ $value }}" @class(['rounded px-3 py-1.5 text-sm transition-colors', 'bg-secondary text-white' => $status === $value, 'text-charcoal hover:bg-mist' => $status !== $value])>{{ $label }}</button>
                @endforeach
            </div>

            <select wire:model.live="album" class="rounded-md border border-border bg-white py-2.5 pr-8 pl-3 text-sm text-charcoal outline-none focus:border-primary" aria-label="Filter by album">
                <option value="">All albums</option>
                @foreach (\App\Models\GalleryPhoto::ALBUMS as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>

            <button type="button" wire:click="create" class="inline-flex h-10 items-center gap-2 rounded-md bg-secondary px-4 text-sm text-white transition-colors hover:bg-charcoal">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                Add photo
            </button>
        </div>
    </div>

    {{-- Grid --}}
    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" wire:loading.class="opacity-60" wire:target="search,status,album">
        @forelse ($this->photos as $photo)
            <li wire:key="photo-{{ $photo->id }}" @class(['flex flex-col overflow-hidden rounded-lg border border-border bg-white', 'opacity-60' => ! $photo->is_active])>
                <div class="relative">
                    <img src="{{ asset($photo->image) }}" alt="{{ $photo->alt }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                    <span class="absolute top-2 left-2 rounded-full bg-white/90 px-2 py-0.5 text-[11px] uppercase tracking-[0.08em] text-charcoal">{{ $photo->albumLabel() }}</span>
                    @if ($photo->show_on_home)
                        <span class="absolute top-2 right-2 rounded-full bg-primary px-2 py-0.5 text-[11px] uppercase tracking-[0.08em] text-white">Home</span>
                    @endif
                </div>

                <div class="flex flex-1 flex-col p-4">
                    <p class="line-clamp-2 text-sm text-secondary">{{ $photo->caption }}</p>
                    <p class="mt-1 text-xs text-stone">Order #{{ $photo->sort_order }}</p>

                    <div class="mt-4 flex items-center gap-4 text-xs text-charcoal">
                        <label class="flex cursor-pointer items-center gap-2">
                            <button
                                type="button"
                                role="switch"
                                wire:click="toggleActive({{ $photo->id }})"
                                aria-checked="{{ $photo->is_active ? 'true' : 'false' }}"
                                @class(['relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors', 'bg-primary' => $photo->is_active, 'bg-border' => ! $photo->is_active])
                            >
                                <span @class(['inline-block size-4 rounded-full bg-white shadow transition-transform', 'translate-x-4.5' => $photo->is_active, 'translate-x-0.5' => ! $photo->is_active])></span>
                            </button>
                            {{ $photo->is_active ? 'Active' : 'Inactive' }}
                        </label>

                        <label class="flex cursor-pointer items-center gap-2">
                            <input type="checkbox" wire:click="toggleHome({{ $photo->id }})" @checked($photo->show_on_home) class="size-4 accent-primary">
                            Home
                        </label>
                    </div>

                    <div class="mt-auto flex items-center gap-1 pt-4">
                        <button type="button" wire:click="edit({{ $photo->id }})" class="rounded-md px-3 py-1.5 text-sm text-charcoal transition-colors hover:bg-mist hover:text-secondary">Edit</button>
                        <button type="button" wire:click="delete({{ $photo->id }})" wire:confirm="Delete this photo permanently?" class="ml-auto rounded-md px-3 py-1.5 text-sm text-error transition-colors hover:bg-error/10">Delete</button>
                    </div>
                </div>
            </li>
        @empty
            <li class="rounded-lg border border-border bg-white px-5 py-20 text-center sm:col-span-2 lg:col-span-3 xl:col-span-4">
                <p class="text-secondary">No photos found</p>
                <p class="mt-1 text-sm text-stone">{{ $search !== '' || $status !== 'all' || $album !== '' ? 'Try clearing your filters.' : 'Add your first photo.' }}</p>
            </li>
        @endforelse
    </ul>

    @if ($this->photos->hasPages())
        <div class="rounded-lg border border-border bg-white px-5 py-3">
            {{ $this->photos->links() }}
        </div>
    @endif

    {{-- Create / edit modal --}}
    <form wire:submit="save">
        <x-admin.modal show="showModal" :title="$editingId ? 'Edit photo' : 'Add photo'">
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <span class="text-sm text-charcoal">Photo</span>
                    <div class="mt-1.5 flex items-center gap-4">
                        @if ($image && method_exists($image, 'isPreviewable') && $image->isPreviewable())
                            <img src="{{ $image->temporaryUrl() }}" alt="" class="aspect-[4/3] w-28 rounded border border-border object-cover">
                        @elseif ($currentImage)
                            <img src="{{ asset($currentImage) }}" alt="" class="aspect-[4/3] w-28 rounded border border-border object-cover">
                        @endif
                        <input type="file" wire:model="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-charcoal file:mr-3 file:rounded-md file:border-0 file:bg-mist file:px-3 file:py-2 file:text-sm file:text-secondary">
                    </div>
                    <p wire:loading wire:target="image" class="mt-1 text-xs text-stone">Uploading…</p>
                    @error('image') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </div>

                <label class="block sm:col-span-2">
                    <span class="text-sm text-charcoal">Caption</span>
                    <input type="text" wire:model="caption" class="input mt-1.5 py-2.5">
                    @error('caption') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block sm:col-span-2">
                    <span class="text-sm text-charcoal">Alt text</span>
                    <input type="text" wire:model="alt" class="input mt-1.5 py-2.5" placeholder="Describe the photo for screen readers">
                    @error('alt') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm text-charcoal">Album</span>
                    <select wire:model="photoAlbum" class="input mt-1.5 py-2.5">
                        @foreach (\App\Models\GalleryPhoto::ALBUMS as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('photoAlbum') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm text-charcoal">Display order</span>
                    <input type="number" min="0" wire:model="sortOrder" class="input mt-1.5 py-2.5">
                    @error('sortOrder') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex items-center gap-3">
                    <input type="checkbox" wire:model="isActive" class="size-4 accent-primary">
                    <span class="text-sm text-charcoal">Active (shown on the website)</span>
                </label>

                <label class="flex items-center gap-3">
                    <input type="checkbox" wire:model="showOnHome" class="size-4 accent-primary">
                    <span class="text-sm text-charcoal">Show in home page carousel</span>
                </label>
            </div>

            <x-slot:footer>
                <button type="button" @click="$wire.showModal = false" class="inline-flex h-10 items-center rounded-md border border-border px-4 text-sm text-charcoal transition-colors hover:border-secondary hover:text-secondary">Cancel</button>
                <button type="submit" wire:loading.attr="disabled" wire:target="save,image" class="inline-flex h-10 items-center rounded-md bg-secondary px-4 text-sm text-white transition-colors hover:bg-charcoal disabled:opacity-50">
                    {{ $editingId ? 'Save changes' : 'Add photo' }}
                </button>
            </x-slot:footer>
        </x-admin.modal>
    </form>
</div>
