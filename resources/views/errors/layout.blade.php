{{--
    Shared error page shell. Deliberately standalone: no database, settings or session lookups,
    so it still renders when the error itself is a database outage or maintenance mode.
    Sections: code, title, message. Optional: actions (replaces the default buttons).
--}}
@php
    $isAdminArea = request()->is('admin', 'admin/*');
    $siteName = config('seo.site_name', config('app.name'));
@endphp
<!DOCTYPE html>
<html lang="en-IN">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="theme-color" content="#111111">
        <meta name="robots" content="noindex, nofollow">

        <title>@yield('title') · {{ $siteName }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-secondary font-light text-white antialiased">
        <main class="relative isolate flex min-h-screen overflow-hidden">
            <img src="{{ asset('images/pages/contact-hero.webp') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[70%_center] opacity-30">
            <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-t from-secondary via-secondary/80 to-secondary/40 md:bg-gradient-to-r md:from-secondary md:via-secondary/85 md:to-secondary/30"></div>

            <div class="mx-auto flex w-full max-w-[1200px] flex-col justify-between px-5 py-10 md:px-10 md:py-12">
                <a href="{{ url($isAdminArea ? '/admin' : '/') }}" class="flex w-fit items-center gap-3">
                    <span class="grid size-9 place-items-center bg-primary text-sm font-medium">AD</span>
                    <span class="text-sm font-medium uppercase tracking-[0.16em]">Anand Dubey</span>
                </a>

                <div class="max-w-2xl py-16">
                    <span class="eyebrow text-white/60">Error @yield('code')</span>

                    <p aria-hidden="true" class="mt-6 text-[clamp(5.5rem,18vw,11rem)] font-light leading-none tracking-[-0.05em] text-white/90">@yield('code')</p>

                    <h1 class="mt-4 text-[clamp(1.75rem,4vw,2.75rem)] font-normal leading-[1.1] tracking-[-0.02em]">@yield('title')</h1>

                    <p class="mt-5 max-w-xl text-lg leading-relaxed text-white/65">@yield('message')</p>

                    <div class="mt-10 flex flex-wrap items-center gap-3">
                        @hasSection('actions')
                            @yield('actions')
                        @else
                            @if ($isAdminArea)
                                <a href="{{ url('/admin') }}" class="inline-flex h-12 items-center rounded-md bg-primary px-6 text-[15px] font-medium text-white transition-colors hover:bg-primary-hover">Go to dashboard</a>
                            @else
                                <a href="{{ url('/') }}" class="inline-flex h-12 items-center rounded-md bg-primary px-6 text-[15px] font-medium text-white transition-colors hover:bg-primary-hover">Back to home</a>
                                <a href="{{ url('/contact') }}" class="inline-flex h-12 items-center rounded-md border border-white/25 px-6 text-[15px] font-medium text-white transition-colors hover:border-white hover:bg-white/5">Contact</a>
                            @endif
                        @endif
                    </div>
                </div>

                <p class="text-sm text-white/40">&copy; {{ now()->year }} {{ $siteName }}</p>
            </div>
        </main>
    </body>
</html>
