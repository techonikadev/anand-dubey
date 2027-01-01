<div class="space-y-6">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 md:flex-row md:items-center">
        <div class="relative flex-1">
            <svg class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-stone" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" /></svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search key, label or value…" class="input bg-white py-2.5 pl-10" aria-label="Search settings">
        </div>

        <button type="button" wire:click="create" class="inline-flex h-10 items-center gap-2 rounded-md bg-secondary px-4 text-sm text-white transition-colors hover:bg-charcoal">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
            Add setting
        </button>
    </div>

    {{-- Groups --}}
    <div class="space-y-6" wire:loading.class="opacity-60" wire:target="search">
        @forelse ($this->groupedSettings as $groupKey => $settings)
            <section wire:key="group-{{ $groupKey }}" class="overflow-hidden rounded-lg border border-border bg-white">
                <div class="flex items-start justify-between gap-4 border-b border-border px-5 py-3">
                    <div>
                        <h2 class="text-xs uppercase tracking-[0.14em] text-stone">{{ \App\Models\Setting::GROUPS[$groupKey] ?? ucfirst($groupKey) }}</h2>
                        @isset (\App\Models\Setting::GROUP_HINTS[$groupKey])
                            <p class="mt-1 text-xs text-muted">{{ \App\Models\Setting::GROUP_HINTS[$groupKey] }}</p>
                        @endisset
                    </div>
                    <button type="button" wire:click="create('{{ $groupKey }}')" class="shrink-0 rounded-md px-3 py-1 text-sm text-charcoal transition-colors hover:bg-mist hover:text-secondary">+ Add</button>
                </div>

                <ul class="divide-y divide-border">
                    @foreach ($settings as $setting)
                        <li wire:key="setting-{{ $setting->id }}" class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:gap-6">
                            <div class="sm:w-56 sm:shrink-0">
                                <p class="text-[15px] text-secondary">{{ $setting->label }}</p>
                                <code class="text-xs text-stone">{{ $setting->key }}</code>
                            </div>

                            <p class="min-w-0 flex-1 truncate text-sm {{ filled($setting->value) ? 'text-charcoal' : 'italic text-muted' }}">
                                {{ filled($setting->value) ? $setting->value : 'Not set' }}
                            </p>

                            <div class="flex shrink-0 items-center gap-1">
                                <button type="button" wire:click="edit({{ $setting->id }})" class="rounded-md px-3 py-1.5 text-sm text-charcoal transition-colors hover:bg-mist hover:text-secondary">Edit</button>
                                <button type="button" wire:click="delete({{ $setting->id }})" wire:confirm="Delete the “{{ $setting->key }}” setting? The website falls back to its built-in value." class="rounded-md px-3 py-1.5 text-sm text-error transition-colors hover:bg-error/10">Delete</button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <div class="rounded-lg border border-border bg-white px-5 py-20 text-center">
                <p class="text-secondary">No settings found</p>
                <p class="mt-1 text-sm text-stone">{{ $search !== '' ? 'Try clearing your search.' : 'Add your first setting.' }}</p>
            </div>
        @endforelse
    </div>

    <livewire:admin.change-password />

    {{-- Create / edit modal --}}
    <form wire:submit="save">
        <x-admin.modal show="showModal" :title="$editingId ? 'Edit setting' : 'Add setting'">
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="text-sm text-charcoal">Label</span>
                    <input type="text" wire:model="label" class="input mt-1.5 py-2.5" placeholder="Contact email">
                    @error('label') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm text-charcoal">Key</span>
                    <input type="text" wire:model="key" class="input mt-1.5 py-2.5 font-mono text-sm" placeholder="{{ $group === 'social' ? 'threads_url' : ($group === 'profiles' ? 'wikidata_url' : 'contact_email') }}">
                    @error('key') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm text-charcoal">Group</span>
                    <select wire:model="group" class="input mt-1.5 py-2.5">
                        @foreach (\App\Models\Setting::GROUPS as $value => $name)
                            <option value="{{ $value }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('group') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm text-charcoal">Type</span>
                    <select wire:model.live="type" class="input mt-1.5 py-2.5">
                        @foreach (\App\Models\Setting::TYPES as $value => $name)
                            <option value="{{ $value }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('type') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block sm:col-span-2">
                    <span class="text-sm text-charcoal">Value</span>
                    @if ($type === 'textarea')
                        <textarea wire:model="value" rows="4" class="input mt-1.5 py-2.5"></textarea>
                    @else
                        <input type="{{ $type === 'text' ? 'text' : $type }}" wire:model="value" class="input mt-1.5 py-2.5">
                    @endif
                    <span class="mt-1 block text-xs text-stone">Leave empty to hide it, or to use the website’s built-in value.</span>
                    @error('value') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm text-charcoal">Display order</span>
                    <input type="number" min="0" wire:model="sortOrder" class="input mt-1.5 py-2.5">
                    @error('sortOrder') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <x-slot:footer>
                <button type="button" @click="$wire.showModal = false" class="inline-flex h-10 items-center rounded-md border border-border px-4 text-sm text-charcoal transition-colors hover:border-secondary hover:text-secondary">Cancel</button>
                <button type="submit" wire:loading.attr="disabled" wire:target="save" class="inline-flex h-10 items-center rounded-md bg-secondary px-4 text-sm text-white transition-colors hover:bg-charcoal disabled:opacity-50">
                    {{ $editingId ? 'Save changes' : 'Add setting' }}
                </button>
            </x-slot:footer>
        </x-admin.modal>
    </form>
</div>
