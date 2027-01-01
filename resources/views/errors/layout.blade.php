{{--
    Shared error page shell in the site's own design: the black site header, a black photo hero
    with the oversized lowercase headline, square uppercase buttons and the black site footer.
    The header and footer need settings from the database; if that lookup fails (e.g. the error
    is a database outage) a static header is shown instead so the page still renders.
    Sections: code, title, message. Optional: actions (replaces the default buttons).
--}}
@php
    $isAdminArea = request()->is('admin', 'admin/*');
    $siteName = config('seo.site_name', config('app.name'));
    $homeUrl = url('/');
    $siteChrome = null;

    if (! $isAdminArea) {
        try {
            $siteChrome = [
                'pageUrl' => url()->current(),
                'homeUrl' => $homeUrl,
                'navigation' => \App\Support\Profile::navigation(),
                'footerLinks' => \App\Support\Profile::footerLinks(),
            ];

            \App\Support\Profile::socialLinks();
        } catch (\Throwable) {
            $siteChrome = null;
        }
    }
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
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500&family=Jost:wght@300;400;500&family=Libre+Baskerville&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css'])

        @if ($siteChrome)
            @livewireStyles
        @endif
    </head>
    <body class="bg-black">
        <div class="home-rs flex min-h-screen flex-col overflow-x-clip">
            @if ($siteChrome)
                @include('partials.site.header-home', $siteChrome)
            @else
                <header class="sticky top-0 z-50 bg-[#111111] text-tertiary">
                    <nav class="mx-auto flex h-[70px] max-w-[1200px] items-center justify-between gap-8 px-5 md:px-10" aria-label="Main">
                        <a href="{{ $isAdminArea ? url('/admin') : $homeUrl }}" class="font-hero text-[22px] font-medium tracking-[-0.02em] text-tertiary">anand dubey<span class="text-primary">.</span></a>
                        @if ($isAdminArea)
                            <span class="text-sm uppercase tracking-[0.14em] text-tertiary/50">Admin</span>
                        @endif
                    </nav>
                </header>
            @endif

            <main id="top" class="relative isolate flex flex-1 overflow-hidden bg-black text-tertiary">
                <img
                    src="{{ asset('images/pages/contact-hero.webp') }}"
                    alt=""
                    decoding="async"
                    class="absolute inset-0 -z-20 size-full object-cover object-[70%_center] opacity-60"
                >
                <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-t from-black/95 via-black/70 to-black/40 md:bg-gradient-to-r md:from-black/95 md:via-black/70 md:to-black/20"></div>

                <div class="mx-auto flex min-h-[560px] w-full max-w-[1200px] items-end px-5 pb-16 pt-24 md:min-h-[calc(100vh-70px)] md:items-center md:px-10 md:py-20">
                    <div class="max-w-2xl">
                        <nav aria-label="Breadcrumb" class="text-sm text-tertiary/60">
                            <ol class="flex items-center gap-2">
                                <li><a href="{{ $isAdminArea ? url('/admin') : $homeUrl }}" class="transition-colors hover:text-tertiary">{{ $isAdminArea ? 'Dashboard' : 'Home' }}</a></li>
                                <li aria-hidden="true">/</li>
                                <li aria-current="page" class="text-tertiary">Error @yield('code')</li>
                            </ol>
                        </nav>

                        <h1 class="mt-6 font-hero font-normal lowercase text-tertiary">
                            <span class="block text-[clamp(2rem,3.6vw,3.25rem)] leading-none tracking-[-0.05em]">error @yield('code')</span>
                            <span class="block text-[clamp(3rem,7vw,6rem)] leading-[0.95] tracking-[-0.045em] text-[#eefaff]">@yield('title')</span>
                        </h1>

                        <p class="mt-6 max-w-xl text-lg leading-snug text-tertiary md:text-xl">@yield('message')</p>

                        <div class="mt-10 flex flex-wrap items-center gap-3">
                            @hasSection('actions')
                                @yield('actions')
                            @elseif ($isAdminArea)
                                <a href="{{ url('/admin') }}" class="rs-btn-light">Go to dashboard <span aria-hidden="true">➜</span></a>
                            @else
                                <a href="{{ $homeUrl }}" class="rs-btn-light">Back to home <span aria-hidden="true">➜</span></a>
                                <a href="{{ url('/contact') }}" class="rs-btn-ghost">Contact</a>
                            @endif
                        </div>

                        <p class="mt-10 text-sm uppercase tracking-[5px] text-tertiary/70">Commercial Laundry · Traditional Businesses · Mentorship</p>
                    </div>
                </div>
            </main>

            @if ($siteChrome)
                @include('partials.site.footer-home', $siteChrome)
            @else
                <footer class="bg-[#040404] text-tertiary">
                    <div class="mx-auto flex max-w-[1200px] flex-col items-center gap-4 border-t border-tertiary/10 px-5 py-8 text-xs uppercase tracking-[0.1em] text-tertiary/40 sm:flex-row sm:justify-between md:px-[50px]">
                        <span>© {{ now()->year }} Anand Dubey</span>
                        <a href="#top" class="transition-colors hover:text-tertiary">Back to top ↑</a>
                    </div>
                </footer>
            @endif
        </div>

        @if ($siteChrome)
            @livewireScripts
        @endif
    </body>
</html>
