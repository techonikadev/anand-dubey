{{--
    Home page footer following robinsharma.com-DESIGN.md: near-black ink (#040404), flat (no shadows),
    centred and spacious, thin neutral rules, wide-tracked uppercase labels.
    Expects: $footerLinks
--}}
<footer class="bg-[#040404] text-tertiary">
    <div class="mx-auto max-w-[1200px] px-5 md:px-[50px]">
        {{-- Brand --}}
        <div class="flex flex-col items-center py-20 text-center md:py-[100px]">
            <a href="#top" class="font-hero text-[22px] font-medium tracking-[-0.02em] text-tertiary md:text-[28px]">anand dubey<span class="text-primary">.</span></a>
            <p class="mt-5 max-w-md text-sm font-light leading-relaxed text-[#a7a7a7]">Traditional Industries. Extraordinary Possibilities. Commercial Laundry · Traditional Businesses · Mentorship.</p>

            <ul class="mt-8 flex items-center gap-3" aria-label="Social media">
                @foreach (\App\Support\Profile::socialLinks() as $social)
                    <li wire:key="footer-social-{{ $loop->index }}">
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer me" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}" class="flex size-10 items-center justify-center rounded-full border border-tertiary/15 text-tertiary/80 transition-colors hover:border-primary hover:text-primary">
                            @switch($social['platform'])
                                @case('facebook')
                                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" /></svg>
                                    @break
                                @case('instagram')
                                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" /><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" /><path d="M17.5 6.5h.01" /></svg>
                                    @break
                                @case('x')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z" /></svg>
                                    @break
                                @case('youtube')
                                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17" /><path d="m10 15 5-3-5-3z" /></svg>
                                    @break
                                @case('linkedin')
                                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" /><rect x="2" y="9" width="4" height="12" /><circle cx="4" cy="4" r="2" /></svg>
                                    @break
                                @case('threads')
                                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7.5c-1.333-3-3.667-4.5-7-4.5-5 0-8 2.5-8 9s3.5 9 8 9 7-3 7-5-1-5-7-5c-2.5 0-3 1.25-3 2.5C9 15.5 10.5 17 12 17c2 0 4-1.5 4-4.5 0-3-2-4.5-4-4.5-1.5 0-2.5.5-3 1.5" /></svg>
                                    @break
                                @case('medium')
                                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><ellipse cx="7" cy="12" rx="5.5" ry="6" /><ellipse cx="16.5" cy="12" rx="2.75" ry="5.6" /><ellipse cx="21.5" cy="12" rx="1" ry="5" /></svg>
                                    @break
                                @default
                                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" /><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" /></svg>
                            @endswitch
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Navigation --}}
        <nav aria-label="Footer" class="border-t border-tertiary/10 py-8">
            <ul class="flex flex-wrap items-center justify-center gap-y-3">
                @foreach ($footerLinks as $label => $href)
                    <li wire:key="footer-nav-{{ $label }}" class="flex items-center">
                        <a href="{{ $href }}" @unless (str_starts_with($href, url('/'))) target="_blank" rel="noopener noreferrer" @endunless class="px-5 text-sm font-normal uppercase tracking-[0.08em] text-tertiary/85 transition-colors hover:text-primary md:px-7">{{ $label }}</a>
                        @unless ($loop->last)
                            <span aria-hidden="true" class="h-4 w-px bg-tertiary/15"></span>
                        @endunless
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Bottom line --}}
        <div class="flex flex-col items-center gap-4 border-t border-tertiary/10 py-8 text-xs uppercase tracking-[0.1em] text-tertiary/40 sm:flex-row sm:justify-between">
            <span>© {{ now()->year }} Anand Dubey</span>
            <a href="#top" class="transition-colors hover:text-tertiary">Back to top ↑</a>
        </div>
    </div>
</footer>
