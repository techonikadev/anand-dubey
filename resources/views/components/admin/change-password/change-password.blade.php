<section class="overflow-hidden rounded-lg border border-border bg-white">
    <h2 class="border-b border-border px-5 py-3 text-xs uppercase tracking-[0.14em] text-stone">Change password</h2>

    <form wire:submit="updatePassword" class="grid gap-5 px-5 py-5 sm:grid-cols-3">
        <label class="block">
            <span class="text-sm text-charcoal">Current password</span>
            <input type="password" wire:model="currentPassword" autocomplete="current-password" class="input mt-1.5 py-2.5">
            @error('currentPassword') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
        </label>

        <label class="block">
            <span class="text-sm text-charcoal">New password</span>
            <input type="password" wire:model="password" autocomplete="new-password" class="input mt-1.5 py-2.5">
            @error('password') <span class="mt-1 block text-xs text-error">{{ $message }}</span> @enderror
        </label>

        <label class="block">
            <span class="text-sm text-charcoal">Confirm new password</span>
            <input type="password" wire:model="password_confirmation" autocomplete="new-password" class="input mt-1.5 py-2.5">
        </label>

        <div class="flex flex-wrap items-center gap-4 sm:col-span-3">
            <button type="submit" wire:loading.attr="disabled" wire:target="updatePassword" class="inline-flex h-10 items-center gap-2 rounded-md bg-secondary px-4 text-sm text-white transition-colors hover:bg-charcoal disabled:opacity-50">
                <svg wire:loading wire:target="updatePassword" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25" /><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" /></svg>
                Update password
            </button>
            <span class="text-xs text-stone">At least 8 characters.</span>

            @if ($saved)
                <span role="status" class="text-sm text-secondary">Password updated.</span>
            @endif
        </div>
    </form>
</section>
