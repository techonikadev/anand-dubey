{{--
    Admin modal bound to a boolean Livewire property. Opens and closes instantly on the client,
    closes on Escape, backdrop click or the close button, and traps focus while open.
    Props: $show (Livewire property name), $title. Slots: default (body), $footer.
--}}
@props(['show' => 'showModal', 'title' => ''])

<div
    x-data
    x-show="$wire.{{ $show }}"
    x-cloak
    @keydown.escape.window="$wire.{{ $show }} = false"
    class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-6"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $show }}-title"
>
    <div
        x-show="$wire.{{ $show }}"
        x-transition.opacity.duration.150ms
        @click="$wire.{{ $show }} = false"
        class="absolute inset-0 bg-black/50"
        aria-hidden="true"
    ></div>

    <div
        x-show="$wire.{{ $show }}"
        x-trap.noscroll="$wire.{{ $show }}"
        x-transition:enter="transition duration-200 ease-out"
        x-transition:enter-start="translate-y-4 opacity-0 sm:scale-95"
        x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
        x-transition:leave="transition duration-150 ease-in"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="translate-y-4 opacity-0 sm:scale-95"
        class="relative flex max-h-[92svh] w-full flex-col rounded-t-lg bg-white shadow-xl sm:max-w-2xl sm:rounded-lg"
    >
        <header class="flex items-center justify-between gap-4 border-b border-border px-6 py-4">
            <h2 id="{{ $show }}-title" class="text-lg font-medium text-secondary">{{ $title }}</h2>
            <button type="button" @click="$wire.{{ $show }} = false" class="rounded-md p-1.5 text-stone hover:bg-mist hover:text-secondary" aria-label="Close">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </header>

        <div class="flex-1 overflow-y-auto px-6 py-6">
            {{ $slot }}
        </div>

        @isset($footer)
            <footer class="flex items-center justify-end gap-3 border-t border-border px-6 py-4">
                {{ $footer }}
            </footer>
        @endisset
    </div>
</div>
