<div class="space-y-6">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 md:flex-row md:items-center">
        <div class="relative flex-1">
            <svg class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-stone" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" /></svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search name, email, organisation or message…" class="input bg-white py-2.5 pl-10" aria-label="Search enquiries">
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="inline-flex rounded-md border border-border bg-white p-1" role="group" aria-label="Filter by status">
                @foreach (['all' => 'All', 'unread' => 'Unread', 'read' => 'Read'] as $value => $label)
                    <button type="button" wire:click="$set('status', '{{ $value }}')" wire:key="status-{{ $value }}" @class(['rounded px-3 py-1.5 text-sm transition-colors', 'bg-secondary text-white' => $status === $value, 'text-charcoal hover:bg-mist' => $status !== $value])>{{ $label }}</button>
                @endforeach
            </div>

            <select wire:model.live="topic" class="rounded-md border border-border bg-white py-2.5 pr-8 pl-3 text-sm text-charcoal outline-none focus:border-primary" aria-label="Filter by topic">
                <option value="">All topics</option>
                @foreach (\App\Models\Enquiry::TOPICS as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>

            <button type="button" wire:click="markAllRead" class="rounded-md border border-border bg-white px-3 py-2.5 text-sm text-charcoal transition-colors hover:border-secondary hover:text-secondary">Mark all read</button>
        </div>
    </div>

    <div class="grid gap-6 {{ $this->selectedEnquiry ? 'lg:grid-cols-5' : '' }}">
        {{-- List --}}
        <section class="overflow-hidden rounded-lg border border-border bg-white {{ $this->selectedEnquiry ? 'lg:col-span-2' : '' }}">
            <ul class="divide-y divide-border" wire:loading.class="opacity-60" wire:target="search,status,topic">
                @forelse ($this->enquiries as $enquiry)
                    <li wire:key="enquiry-{{ $enquiry->id }}">
                        <button type="button" wire:click="select({{ $enquiry->id }})" @class(['flex w-full items-start gap-4 px-5 py-4 text-left transition-colors', 'bg-mist' => $selected === $enquiry->id, 'hover:bg-mist/60' => $selected !== $enquiry->id])>
                            <span class="mt-2 size-2 shrink-0 rounded-full {{ $enquiry->isUnread() ? 'bg-primary' : 'bg-transparent' }}" aria-hidden="true"></span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-baseline justify-between gap-3">
                                    <span class="truncate text-[15px] {{ $enquiry->isUnread() ? 'font-medium text-secondary' : 'text-charcoal' }}">{{ $enquiry->name }}</span>
                                    <time class="shrink-0 text-xs text-stone" datetime="{{ $enquiry->created_at->toIso8601String() }}">{{ $enquiry->created_at->isToday() ? $enquiry->created_at->format('g:i a') : $enquiry->created_at->format('j M') }}</time>
                                </span>
                                <span class="mt-1 flex items-center gap-2">
                                    <span class="rounded-full bg-mist px-2 py-0.5 text-[11px] uppercase tracking-[0.08em] text-charcoal">{{ $enquiry->topicLabel() }}</span>
                                    @if ($enquiry->organisation)
                                        <span class="truncate text-xs text-stone">{{ $enquiry->organisation }}</span>
                                    @endif
                                </span>
                                <span class="mt-1.5 line-clamp-1 block text-sm text-stone">{{ $enquiry->message }}</span>
                            </span>
                        </button>
                    </li>
                @empty
                    <li class="px-5 py-20 text-center">
                        <svg class="mx-auto size-10 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        <p class="mt-4 text-secondary">No enquiries found</p>
                        <p class="mt-1 text-sm text-stone">{{ $search !== '' || $status !== 'all' || $topic !== '' ? 'Try clearing your filters.' : 'Messages from the contact form will appear here.' }}</p>
                    </li>
                @endforelse
            </ul>

            @if ($this->enquiries->hasPages())
                <div class="border-t border-border px-5 py-3">
                    {{ $this->enquiries->links() }}
                </div>
            @endif
        </section>

        {{-- Detail --}}
        @if ($enquiry = $this->selectedEnquiry)
            <article wire:key="detail-{{ $enquiry->id }}" class="rounded-lg border border-border bg-white lg:col-span-3 lg:self-start lg:sticky lg:top-24">
                <header class="flex items-start justify-between gap-4 border-b border-border px-6 py-5">
                    <div class="min-w-0">
                        <span class="rounded-full bg-primary/10 px-2.5 py-1 text-[11px] uppercase tracking-[0.1em] text-primary-hover">{{ $enquiry->topicLabel() }}</span>
                        <h2 class="mt-3 text-xl font-normal text-secondary">{{ $enquiry->name }}</h2>
                        <p class="mt-1 text-sm text-stone">
                            <a href="mailto:{{ $enquiry->email }}" class="hover:text-primary">{{ $enquiry->email }}</a>
                            @if ($enquiry->organisation) · {{ $enquiry->organisation }} @endif
                        </p>
                    </div>
                    <button type="button" wire:click="closeSelected" class="rounded-md p-1.5 text-stone hover:bg-mist hover:text-secondary" aria-label="Close">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </header>

                <div class="px-6 py-6">
                    <p class="text-xs uppercase tracking-[0.12em] text-muted">Received {{ $enquiry->created_at->format('l, j F Y · g:i a') }}</p>
                    <div class="mt-4 whitespace-pre-line text-[15px] leading-relaxed text-charcoal">{{ $enquiry->message }}</div>
                </div>

                <footer class="flex flex-wrap items-center gap-3 border-t border-border px-6 py-4">
                    <a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: '.$enquiry->topicLabel()) }}" class="inline-flex h-10 items-center gap-2 rounded-md bg-secondary px-4 text-sm text-white transition-colors hover:bg-charcoal">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" /></svg>
                        Reply by email
                    </a>
                    <button type="button" wire:click="toggleRead({{ $enquiry->id }})" class="inline-flex h-10 items-center rounded-md border border-border px-4 text-sm text-charcoal transition-colors hover:border-secondary hover:text-secondary">
                        Mark as {{ $enquiry->isUnread() ? 'read' : 'unread' }}
                    </button>
                    <button type="button" wire:click="delete({{ $enquiry->id }})" wire:confirm="Delete this enquiry permanently?" class="ml-auto inline-flex h-10 items-center rounded-md px-3 text-sm text-error transition-colors hover:bg-error/10">
                        Delete
                    </button>
                </footer>
            </article>
        @endif
    </div>
</div>
