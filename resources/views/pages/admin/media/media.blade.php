<div class="space-y-6">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 md:flex-row md:items-center">
        <div class="relative flex-1">
            <svg class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-stone" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" /></svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search title or outlet…" class="input bg-white py-2.5 pl-10" aria-label="Search media">
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="inline-flex rounded-md border border-border bg-white p-1" role="group" aria-label="Filter by status">
                @foreach (['all' => 'All', 'active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                    <button type="button" wire:click="$set('status', '{{ $value }}')" wire:key="status-{{ $value }}" @class(['rounded px-3 py-1.5 text-sm transition-colors', 'bg-secondary text-white' => $status === $value, 'text-charcoal hover:bg-mist' => $status !== $value])>{{ $label }}</button>
                @endforeach
            </div>

            <button type="button" wire:click="create" class="inline-flex h-10 items-center gap-2 rounded-md bg-secondary px-4 text-sm text-white transition-colors hover:bg-charcoal">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                Add story
            </button>
        </div>
    </div>

    {{-- List --}}
    <section class="overflow-hidden rounded-lg border border-border bg-white">
        <ul class="divide-y divide-border" wire:loading.class="opacity-60" wire:target="search,status">
            @forelse ($this->stories as $story)
                <li wire:key="media-{{ $story->id }}" class="flex items-center gap-4 px-5 py-4">
                    <img src="{{ asset($story->image) }}" alt="" class="h-16 w-12 shrink-0 rounded border border-border object-cover object-top" loading="lazy">

                    <div class="min-w-0 flex-1">
                        <p class="flex flex-wrap items-center gap-2">
                            <span class="text-[15px] font-medium text-secondary">{{ $story->outlet }}</span>
                            <span class="rounded-full bg-mist px-2 py-0.5 text-[11px] uppercase tracking-[0.08em] text-charcoal">{{ $story->type }}</span>
                            <span class="text-xs text-stone">{{ $story->date_label }}</span>
                        </p>
                        <p class="mt-1 line-clamp-1 text-sm text-charcoal">{{ $story->title }}</p>
                        <a href="{{ $story->linkUrl() }}" target="_blank" rel="noopener noreferrer" class="mt-0.5 block truncate text-xs text-stone hover:text-primary">{{ $story->url }}</a>
                    </div>

                    <span class="hidden text-xs text-stone sm:block" title="Display order">#{{ $story->sort_order }}</span>

                    <button
                        type="button"
                        role="switch"
                        wire:click="toggleActive({{ $story->id }})"
                        aria-checked="{{ $story->is_active ? 'true' : 'false' }}"
                        aria-label="{{ $story->is_active ? 'Active' : 'Inactive' }}: {{ $story->outlet }}"
                        @class(['relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors', 'bg-primary' => $story->is_active, 'bg-border' => ! $story->is_active])
                    >
                        <span @class(['inline-block size-5 rounded-full bg-white shadow transition-transform', 'translate-x-5' => $story->is_active, 'translate-x-0.5' => ! $story->is_active])></span>
                    </button>

                    <div class="flex shrink-0 items-center gap-1">
                        <button type="button" wire:click="edit({{ $story->id }})" class="rounded-md px-3 py-1.5 text-sm text-charcoal transition-colors hover:bg-mist hover:text-secondary">Edit</button>
                        <button type="button" wire:click="delete({{ $story->id }})" wire:confirm="Delete this story permanently?" class="rounded-md px-3 py-1.5 text-sm text-error transition-colors hover:bg-error/10">Delete</button>
                    </div>
                </li>
            @empty
                <li class="px-5 py-20 text-center">
                    <p class="text-secondary">No stories found</p>
                    <p class="mt-1 text-sm text-stone">{{ $search !== '' || $status !== 'all' ? 'Try clearing your filters.' : 'Add your first press story.' }}</p>
                </li>
            @endforelse
        </ul>

        @if ($this->stories->hasPages())
            <div class="border-t border-border px-5 py-3">
                {{ $this->stories->links() }}
            </div>
        @endif
    </section>

    {{-- Create / edit modal --}}
    <form wire:submit="save">
        <x-admin.modal show="showModal" :title="$editingId ? 'Edit story' : 'Add story'">
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="text-sm text-charcoal">Outlet</span>
                    <input type="text" wire:model="outlet" class="input mt-1.5 py-2.5" placeholder="CEO India Magazine">
                    @error('outlet') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm text-charcoal">Type</span>
                    <select wire:model="type" class="input mt-1.5 py-2.5">
                        @foreach (\App\Models\Media::TYPES as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                    @error('type') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block sm:col-span-2">
                    <span class="text-sm text-charcoal">Headline</span>
                    <input type="text" wire:model="headline" class="input mt-1.5 py-2.5">
                    @error('headline') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block sm:col-span-2">
                    <span class="text-sm text-charcoal">Link</span>
                    <input type="text" wire:model="url" class="input mt-1.5 py-2.5" placeholder="https://… or media/file.pdf">
                    @error('url') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm text-charcoal">Date / issue</span>
                    <input type="text" wire:model="dateLabel" class="input mt-1.5 py-2.5" placeholder="Nov 2025">
                    @error('dateLabel') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm text-charcoal">Display order</span>
                    <input type="number" min="0" wire:model="sortOrder" class="input mt-1.5 py-2.5">
                    @error('sortOrder') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <div class="sm:col-span-2">
                    <span class="text-sm text-charcoal">Featured image</span>
                    <div class="mt-1.5 flex items-center gap-4">
                        @if ($image && method_exists($image, 'isPreviewable') && $image->isPreviewable())
                            <img src="{{ $image->temporaryUrl() }}" alt="" class="h-20 w-16 rounded border border-border object-cover object-top">
                        @elseif ($currentImage)
                            <img src="{{ asset($currentImage) }}" alt="" class="h-20 w-16 rounded border border-border object-cover object-top">
                        @endif
                        <input type="file" wire:model="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-charcoal file:mr-3 file:rounded-md file:border-0 file:bg-mist file:px-3 file:py-2 file:text-sm file:text-secondary">
                    </div>
                    <p wire:loading wire:target="image" class="mt-1 text-xs text-stone">Uploading…</p>
                    @error('image') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </div>

                <label class="block sm:col-span-2">
                    <span class="text-sm text-charcoal">Image alt text</span>
                    <input type="text" wire:model="imageAlt" class="input mt-1.5 py-2.5">
                    @error('imageAlt') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex items-center gap-3 sm:col-span-2">
                    <input type="checkbox" wire:model="isActive" class="size-4 accent-primary">
                    <span class="text-sm text-charcoal">Active (shown on the website)</span>
                </label>
            </div>

            <x-slot:footer>
                <button type="button" @click="$wire.showModal = false" class="inline-flex h-10 items-center rounded-md border border-border px-4 text-sm text-charcoal transition-colors hover:border-secondary hover:text-secondary">Cancel</button>
                <button type="submit" wire:loading.attr="disabled" wire:target="save,image" class="inline-flex h-10 items-center rounded-md bg-secondary px-4 text-sm text-white transition-colors hover:bg-charcoal disabled:opacity-50">
                    {{ $editingId ? 'Save changes' : 'Add story' }}
                </button>
            </x-slot:footer>
        </x-admin.modal>
    </form>
</div>
