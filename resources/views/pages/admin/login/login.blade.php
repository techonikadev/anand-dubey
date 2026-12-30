<div class="grid min-h-screen lg:grid-cols-2">
    {{-- Brand panel --}}
    <div class="relative hidden overflow-hidden bg-secondary lg:block">
        <img src="{{ asset('images/pages/contact-hero.webp') }}" alt="" class="absolute inset-0 size-full object-cover object-[70%_center] opacity-50">
        <div class="absolute inset-0 bg-gradient-to-t from-secondary via-secondary/60 to-secondary/20"></div>

        <div class="relative flex h-full flex-col justify-between p-12 text-white">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid size-9 place-items-center bg-primary text-sm font-medium">AD</span>
                <span class="text-sm font-medium uppercase tracking-[0.16em]">Anand Dubey</span>
            </a>

            <div class="max-w-md">
                <span class="eyebrow text-white/60">Admin console</span>
                <p class="mt-5 text-[40px] font-light leading-[1.1]">Every great conversation begins with a hello.</p>
                <p class="mt-5 text-white/60">Review enquiries, speaking invitations and media requests from one place.</p>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <div class="flex items-center justify-center px-5 py-12 sm:px-10">
        <div class="w-full max-w-[400px]">
            <a href="{{ route('home') }}" class="mb-10 flex items-center gap-3 lg:hidden">
                <span class="grid size-9 place-items-center bg-primary text-sm font-medium text-white">AD</span>
                <span class="text-sm font-medium uppercase tracking-[0.16em] text-secondary">Anand Dubey</span>
            </a>

            <h1 class="text-[32px] font-normal leading-tight text-secondary">Welcome back</h1>
            <p class="mt-2 text-stone">Sign in to manage the website.</p>

            <form wire:submit="login" class="mt-10 space-y-5" novalidate>
                <label class="block">
                    <span class="text-sm font-medium text-charcoal">Email address</span>
                    <input type="email" wire:model="email" class="input mt-2 bg-white" autocomplete="username" autofocus placeholder="you@example.com">
                    @error('email') <span class="mt-1.5 block text-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block" x-data="{ visible: false }">
                    <span class="text-sm font-medium text-charcoal">Password</span>
                    <span class="relative mt-2 block">
                        <input :type="visible ? 'text' : 'password'" type="password" wire:model="password" class="input bg-white pr-16" autocomplete="current-password" placeholder="••••••••">
                        <button type="button" @click="visible = ! visible" class="absolute inset-y-0 right-0 px-4 text-xs font-medium uppercase tracking-[0.1em] text-stone hover:text-secondary" x-text="visible ? 'Hide' : 'Show'">Show</button>
                    </span>
                    @error('password') <span class="mt-1.5 block text-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex cursor-pointer items-center gap-2.5 text-sm text-charcoal">
                    <input type="checkbox" wire:model="remember" class="size-4 rounded border-border accent-primary">
                    Keep me signed in
                </label>

                <button type="submit" class="flex h-12 w-full items-center justify-center gap-2 rounded-md bg-secondary text-[15px] font-medium text-white transition-colors hover:bg-charcoal focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:opacity-60" wire:loading.attr="disabled" wire:target="login">
                    <svg wire:loading wire:target="login" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity=".25" stroke-width="3" /><path d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" /></svg>
                    <span wire:loading.remove wire:target="login">Sign in</span>
                    <span wire:loading wire:target="login">Signing in…</span>
                </button>
            </form>

            <p class="mt-10 text-center text-sm text-stone">
                <a href="{{ route('home') }}" class="hover:text-secondary">← Back to website</a>
            </p>
        </div>
    </div>
</div>
