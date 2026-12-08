<x-layouts::auth :title="__('Forgot password')">
    <div class="relative flex flex-col gap-4">
        {{-- Top Brand Accent Rule --}}
        <div class="mx-auto h-1 w-16 rounded-full bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

        {{-- Institutional Context Badge & Header --}}
        <div class="flex flex-col items-center text-center">
            <div
                class="mb-2 inline-flex items-center gap-1.5 rounded-full border border-sky-200/90 bg-sky-50/90 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#073B65] dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300"
            >
                <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                <flux:icon.envelope class="size-3 text-[#019ed5]" />
                <span>{{ __('Password Recovery · Staff Portal') }}</span>
            </div>

            <x-auth-header
                :title="__('Forgot password')"
                :description="__('Enter your institutional email to receive a reset link')"
            />
        </div>

        {{-- Session Status (Reset Link Sent Confirmation) --}}
        @if (session('status'))
            <div
                role="status"
                class="flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50/90 px-3.5 py-2.5 text-xs text-emerald-800 shadow-2xs dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-200"
            >
                <flux:icon.check-circle class="mt-0.5 size-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
                <p class="font-semibold leading-snug">
                    {{ session('status') }}
                </p>
            </div>
        @endif

        {{-- Validation Error Banner --}}
        @if ($errors->any())
            <div
                role="alert"
                class="flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50/95 px-3.5 py-2.5 text-xs text-rose-800 shadow-2xs dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200"
            >
                <flux:icon.exclamation-circle class="mt-0.5 size-4 shrink-0 text-rose-600 dark:text-rose-400" />
                <div class="space-y-0.5">
                    <p class="font-bold leading-tight">{{ __('Unable to send reset link') }}</p>
                    <p class="text-[11px] leading-snug text-rose-700/90 dark:text-rose-300/90">
                        {{ $errors->first() }}
                    </p>
                </div>
            </div>
        @endif

        {{-- Forgot Password Form --}}
        <form
            method="POST"
            action="{{ route('password.email') }}"
            x-data="{ submitting: false }"
            @submit="submitting = true"
            @pageshow.window="submitting = false"
            class="flex flex-col gap-4"
        >
            @csrf

            {{-- Institutional Email Address --}}
            <flux:input
                name="email"
                :value="old('email')"
                :label="__('Institutional Email')"
                type="email"
                icon="envelope"
                required
                autofocus
                autocomplete="email"
                placeholder="name@bma.ac.ke"
            />

            {{-- Submit Button --}}
            <flux:button
                variant="primary"
                type="submit"
                x-bind:disabled="submitting"
                class="w-full cursor-pointer bg-[#073B65] font-bold text-white shadow-sm transition hover:bg-[#075985] focus:ring-2 focus:ring-[#019ed5]/40 disabled:cursor-not-allowed disabled:opacity-75"
                data-test="email-password-reset-link-button"
            >
                <span x-show="!submitting" class="inline-flex items-center justify-center gap-2">
                    <span>{{ __('Email password reset link') }}</span>
                    <flux:icon.arrow-right class="size-4 text-[#F4C542]" />
                </span>

                <span x-show="submitting" x-cloak class="inline-flex items-center justify-center gap-2">
                    <flux:icon.arrow-path class="size-4 animate-spin text-[#F4C542]" />
                    <span>{{ __('Sending reset link...') }}</span>
                </span>
            </flux:button>
        </form>

        {{-- Return to Sign In Footer --}}
        <div class="border-t border-slate-200/80 pt-3 text-center text-xs text-slate-600 rtl:space-x-reverse dark:border-neutral-800 dark:text-neutral-400">
            <span>{{ __('Or, return to') }}</span>
            <flux:link
                :href="route('login')"
                wire:navigate
                class="inline-flex items-center gap-1 font-bold text-[#073B65] transition hover:text-[#019ed5] dark:text-sky-400 dark:hover:text-sky-300"
            >
                <span>{{ __('log in') }}</span>
            </flux:link>
        </div>
    </div>
</x-layouts::auth>