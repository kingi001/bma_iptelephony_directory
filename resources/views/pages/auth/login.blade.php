<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-5">
        {{-- Top Accent Bar & Institutional Header --}}
        <div class="flex flex-col items-center text-center">
            <div
                class="mb-3 inline-flex items-center gap-1.5 rounded-full border border-sky-200/80 bg-sky-50/90 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#073B65] dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300"
            >
                <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                {{ __('Bandari Maritime Academy · Staff Portal') }}
            </div>

            <x-auth-header
                :title="__('Welcome back')"
                :description="__('Sign in with your institutional credentials or passkey to continue')"
            />
        </div>

        {{-- Session Status (e.g., Password Reset Confirmation) --}}
        <x-auth-session-status class="text-center" :status="session('status')" />

        {{-- Validation / Authentication Error Banner --}}
        @if ($errors->any())
            <div
                role="alert"
                class="flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50/90 px-3.5 py-2.5 text-xs text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200"
            >
                <flux:icon.exclamation-circle class="mt-0.5 size-4 shrink-0 text-rose-600 dark:text-rose-400" />
                <div class="space-y-0.5">
                    <p class="font-bold">{{ __('Authentication failed') }}</p>
                    <p class="text-[11px] leading-relaxed text-rose-700/90 dark:text-rose-300/90">
                        {{ $errors->first() }}
                    </p>
                </div>
            </div>
        @endif

        {{-- Passkey Sign-In Option --}}
        <x-passkey-verify />

        {{-- Credentials Form --}}
        <form
            method="POST"
            action="{{ route('login.store') }}"
            x-data="{ submitting: false }"
            @submit="submitting = true"
            @pageshow.window="submitting = false"
            class="flex flex-col gap-4"
        >
            @csrf

            {{-- Email Address --}}
            <flux:input
                name="email"
                :label="__('Institutional Email')"
                :value="old('email')"
                type="email"
                icon="envelope"
                required
                autofocus
                autocomplete="email"
                placeholder="name@bma.ac.ke"
            />

            {{-- Password + Forgot Link --}}
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between">
                    <flux:label for="password">{{ __('Password') }}</flux:label>

                    @if (Route::has('password.request'))
                        <flux:link
                            class="text-xs font-semibold text-[#019ed5] transition hover:text-[#073B65] dark:text-sky-400 dark:hover:text-sky-300"
                            :href="route('password.request')"
                            wire:navigate
                        >
                            {{ __('Forgot password?') }}
                        </flux:link>
                    @endif
                </div>

                <flux:input
                    id="password"
                    name="password"
                    type="password"
                    icon="lock-closed"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Enter your password')"
                    viewable
                />
            </div>

            {{-- Remember Me & Security Indicator --}}
            <div class="flex items-center justify-between gap-2 pt-0.5">
                <flux:checkbox
                    name="remember"
                    :label="__('Keep me signed in')"
                    :checked="old('remember')"
                />

                <span
                    class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400"
                >
                    <flux:icon.shield-check class="size-3.5" />
                    {{ __('2FA Ready') }}
                </span>
            </div>

            {{-- Submit Button --}}
            <flux:button
                variant="primary"
                type="submit"
                x-bind:disabled="submitting"
                class="mt-1 w-full cursor-pointer bg-[#073B65] font-bold text-white shadow-sm transition hover:bg-[#075985] focus:ring-2 focus:ring-[#019ed5]/40 disabled:cursor-not-allowed disabled:opacity-75"
                data-test="login-button"
            >
                <span x-show="!submitting" class="inline-flex items-center justify-center gap-2">
                    <span>{{ __('Sign in') }}</span>
                    <flux:icon.arrow-right class="size-4 text-[#F4C542]" />
                </span>

                <span x-show="submitting" x-cloak class="inline-flex items-center justify-center gap-2">
                    <flux:icon.arrow-path class="size-4 animate-spin text-[#F4C542]" />
                    <span>{{ __('Signing in...') }}</span>
                </span>
            </flux:button>
        </form>

        {{-- Registration Footer --}}
        @if (Route::has('register'))
            <div class="border-t border-slate-200/80 pt-4 text-center text-xs text-slate-600 dark:border-neutral-800 dark:text-neutral-400">
                <span>{{ __('Need portal access?') }}</span>
                <flux:link
                    class="font-bold text-[#073B65] hover:text-[#019ed5] dark:text-sky-400"
                    :href="route('register')"
                    wire:navigate
                >
                    {{ __('Create an account') }}
                </flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>