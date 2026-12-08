<x-layouts::auth :title="__('Confirm password')">
    <div class="relative flex flex-col gap-3.5">
        {{-- Top Brand Accent Rule --}}
        <div class="mx-auto h-1 w-16 rounded-full bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

        {{-- Institutional Security Badge & Header --}}
        <div class="flex flex-col items-center text-center">
            <div
                class="mb-1.5 inline-flex items-center gap-1.5 rounded-full border border-sky-200/90 bg-sky-50/90 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#073B65] dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300"
            >
                <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                <flux:icon.shield-check class="size-3 text-[#019ed5]" />
                <span>{{ __('Security Verification · Staff Portal') }}</span>
            </div>

            <x-auth-header
                :title="__('Confirm password')"
                :description="__('Verify your credentials before accessing this protected area')"
            />
        </div>

        {{-- Session Status --}}
        <x-auth-session-status class="text-center text-xs" :status="session('status')" />

        {{-- Validation Error Banner --}}
        @if ($errors->any())
            <div
                role="alert"
                class="flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50/95 px-3 py-2 text-xs text-rose-800 shadow-2xs dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200"
            >
                <flux:icon.exclamation-circle class="mt-0.5 size-4 shrink-0 text-rose-600 dark:text-rose-400" />
                <div class="space-y-0.5">
                    <p class="font-bold leading-tight">{{ __('Verification failed') }}</p>
                    <p class="text-[11px] leading-snug text-rose-700/90 dark:text-rose-300/90">
                        {{ $errors->first() }}
                    </p>
                </div>
            </div>
        @endif

        {{-- Passkey Confirmation Option --}}
        <x-passkey-verify
            options-route="passkey.confirm-options"
            submit-route="passkey.confirm"
            :label="__('Confirm with passkey')"
            :loading-label="__('Confirming...')"
            :separator="__('Or confirm with password')"
        />

        {{-- Password Confirmation Form --}}
        <form
            method="POST"
            action="{{ route('password.confirm.store') }}"
            x-data="{ submitting: false }"
            @submit="submitting = true"
            @pageshow.window="submitting = false"
            class="flex flex-col gap-3"
        >
            @csrf

            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                icon="lock-closed"
                required
                autofocus
                autocomplete="current-password"
                :placeholder="__('Enter your current password')"
                viewable
            />

            <flux:button
                variant="primary"
                type="submit"
                x-bind:disabled="submitting"
                class="mt-0.5 w-full cursor-pointer bg-[#073B65] font-bold text-white shadow-sm transition hover:bg-[#075985] focus:ring-2 focus:ring-[#019ed5]/40 disabled:cursor-not-allowed disabled:opacity-75"
                data-test="confirm-password-button"
            >
                <span x-show="!submitting" class="inline-flex items-center justify-center gap-2">
                    <span>{{ __('Confirm') }}</span>
                    <flux:icon.arrow-right class="size-4 text-[#F4C542]" />
                </span>

                <span x-show="submitting" x-cloak class="inline-flex items-center justify-center gap-2">
                    <flux:icon.arrow-path class="size-4 animate-spin text-[#F4C542]" />
                    <span>{{ __('Confirming...') }}</span>
                </span>
            </flux:button>
        </form>

        {{-- Cancel / Back Footer --}}
        <div class="border-t border-slate-200/80 pt-2.5 text-center dark:border-neutral-800">
            <flux:link
                :href="route('directory.index')"
                wire:navigate
                class="inline-flex items-center gap-1.5 text-xs font-bold text-[#073B65] transition hover:text-[#019ed5] dark:text-sky-400 dark:hover:text-sky-300"
            >
                <flux:icon.arrow-left class="size-3.5 text-[#019ed5]" />
                <span>{{ __('Return to directory') }}</span>
            </flux:link>
        </div>
    </div>
</x-layouts::auth>