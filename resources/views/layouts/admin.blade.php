@php
    $adminNavigation = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['label' => 'Enquiries', 'route' => 'admin.enquiries', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'badge' => \App\Models\Enquiry::unread()->count()],
        ['label' => 'Media', 'route' => 'admin.media', 'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
        ['label' => 'Gallery', 'route' => 'admin.gallery', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['label' => 'Settings', 'route' => 'admin.settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z'],
    ];
    $adminUser = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="en-IN">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="theme-color" content="#111111">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ isset($title) ? $title.' · ' : '' }}Admin · {{ config('seo.site_name', config('app.name')) }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body class="min-h-screen bg-mist font-normal" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        {{-- Mobile backdrop --}}
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden" x-cloak></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-secondary text-white/70 transition-transform duration-200 lg:translate-x-0"
        >
            <div class="flex h-16 items-center gap-3 border-b border-white/10 px-6">
                <span class="grid size-8 place-items-center bg-primary text-sm font-medium text-white">AD</span>
                <div class="leading-tight">
                    <p class="text-sm font-medium uppercase tracking-[0.14em] text-white">Anand Dubey</p>
                    <p class="text-[11px] uppercase tracking-[0.18em] text-white/40">Admin</p>
                </div>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-6" aria-label="Admin">
                <p class="px-3 pb-2 text-[11px] uppercase tracking-[0.18em] text-white/35">Manage</p>
                @foreach ($adminNavigation as $item)
                    @php $isCurrent = request()->routeIs($item['route']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'group flex items-center gap-3 rounded-md px-3 py-2.5 text-[15px] transition-colors',
                            'bg-white/10 text-white' => $isCurrent,
                            'hover:bg-white/5 hover:text-white' => ! $isCurrent,
                        ])
                        @if ($isCurrent) aria-current="page" @endif
                    >
                        <svg class="size-5 shrink-0 {{ $isCurrent ? 'text-primary' : 'text-white/40 group-hover:text-white/70' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                        </svg>
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if (! empty($item['badge']))
                            <span class="rounded-full bg-primary px-2 py-0.5 text-[11px] font-medium text-white">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-3">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-md px-3 py-2.5 text-[15px] transition-colors hover:bg-white/5 hover:text-white">
                    <svg class="size-5 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    View website
                </a>
            </div>
        </aside>

        <div class="lg:pl-64">
            {{-- Top bar --}}
            <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-border bg-white/90 px-4 backdrop-blur md:px-8">
                <button type="button" @click="sidebarOpen = true" class="-ml-1 rounded-md p-2 text-charcoal hover:bg-mist lg:hidden" aria-label="Open menu">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>

                <h1 class="text-lg font-medium text-secondary">{{ $title ?? 'Admin' }}</h1>

                <div class="ml-auto flex items-center gap-3" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = ! open" class="flex items-center gap-3 rounded-full py-1 pr-2 pl-1 transition-colors hover:bg-mist" :aria-expanded="open">
                        <span class="grid size-8 place-items-center rounded-full bg-secondary text-xs font-medium uppercase text-white">{{ \Illuminate\Support\Str::of($adminUser->name)->explode(' ')->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}</span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block text-sm font-medium text-secondary">{{ $adminUser->name }}</span>
                            <span class="block text-xs text-stone">{{ $adminUser->email }}</span>
                        </span>
                        <svg class="size-4 text-stone" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                    </button>

                    <div x-show="open" x-transition.origin.top.right x-cloak class="absolute top-14 right-4 w-56 rounded-lg border border-border bg-white p-1.5 shadow-lg md:right-8">
                        <div class="border-b border-border px-3 py-2.5 sm:hidden">
                            <p class="text-sm font-medium text-secondary">{{ $adminUser->name }}</p>
                            <p class="truncate text-xs text-stone">{{ $adminUser->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left text-sm text-charcoal hover:bg-mist hover:text-secondary">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-[1200px] px-4 py-8 md:px-8 md:py-10">
                {{ $slot }}
            </main>
        </div>

        @livewireScripts
    </body>
</html>
