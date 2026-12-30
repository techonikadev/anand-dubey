<div class="space-y-8">
    <div>
        <h2 class="text-2xl font-normal text-secondary">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h2>
        <p class="mt-1 text-stone">Here’s what’s been happening on the website.</p>
    </div>

    {{-- Stats --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($this->stats as $stat)
            <div wire:key="stat-{{ $loop->index }}" class="rounded-lg border border-border bg-white p-5">
                <p class="text-sm text-stone">{{ $stat['label'] }}</p>
                <p @class(['mt-2 text-[34px] font-normal leading-none tabular-nums', 'text-primary' => $loop->index === 1 && $stat['value'] > 0, 'text-secondary' => ! ($loop->index === 1 && $stat['value'] > 0)])>{{ number_format($stat['value']) }}</p>
                <p class="mt-3 text-xs uppercase tracking-[0.12em] text-muted">{{ $stat['hint'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Recent enquiries --}}
        <section class="rounded-lg border border-border bg-white lg:col-span-2">
            <div class="flex items-center justify-between border-b border-border px-5 py-4">
                <h3 class="font-medium text-secondary">Recent enquiries</h3>
                <a href="{{ route('admin.enquiries') }}" class="text-sm text-stone hover:text-primary">View all →</a>
            </div>

            <ul class="divide-y divide-border">
                @forelse ($this->recentEnquiries as $enquiry)
                    <li wire:key="recent-{{ $enquiry->id }}">
                        <a href="{{ route('admin.enquiries', ['selected' => $enquiry->id]) }}" class="flex items-start gap-4 px-5 py-4 transition-colors hover:bg-mist">
                            <span class="mt-2 size-2 shrink-0 rounded-full {{ $enquiry->isUnread() ? 'bg-primary' : 'bg-transparent' }}" aria-hidden="true"></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-baseline justify-between gap-3">
                                    <p class="truncate text-[15px] {{ $enquiry->isUnread() ? 'font-medium text-secondary' : 'text-charcoal' }}">{{ $enquiry->name }}</p>
                                    <time class="shrink-0 text-xs text-stone" datetime="{{ $enquiry->created_at->toIso8601String() }}">{{ $enquiry->created_at->diffForHumans(short: true) }}</time>
                                </div>
                                <p class="mt-0.5 text-xs uppercase tracking-[0.1em] text-muted">{{ $enquiry->topicLabel() }}</p>
                                <p class="mt-1 truncate text-sm text-stone">{{ $enquiry->message }}</p>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-14 text-center">
                        <p class="text-secondary">No enquiries yet</p>
                        <p class="mt-1 text-sm text-stone">Messages sent through the contact form will appear here.</p>
                    </li>
                @endforelse
            </ul>
        </section>

        {{-- Topic breakdown --}}
        <section class="rounded-lg border border-border bg-white">
            <div class="border-b border-border px-5 py-4">
                <h3 class="font-medium text-secondary">By topic</h3>
            </div>
            <ul class="space-y-5 p-5">
                @foreach ($this->topicBreakdown as $topic => $row)
                    <li wire:key="topic-{{ $topic }}">
                        <div class="flex items-baseline justify-between text-sm">
                            <span class="text-charcoal">{{ $row['label'] }}</span>
                            <span class="tabular-nums text-stone">{{ $row['count'] }}</span>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-mist">
                            <div class="h-full rounded-full bg-primary" style="width: {{ $row['percent'] }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</div>
