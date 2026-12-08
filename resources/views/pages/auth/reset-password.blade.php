<x-layouts::auth :title="__('Reset password')">
    <div class="flex flex-col gap-5">
        {{-- Institutional Security Badge & Header --}}
        <div class="flex flex-col items-center text-center">
            <div
                class="mb-3 inline-flex items-center gap-1.5 rounded-full border border-sky-200/80 bg-sky-50/90 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#073B65] dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300"
            >
                <flux:icon.key class="size-3.5 text-[#019ed5]" />
                {{ __('Credential Recovery · Staff Portal') }}
            </div>

            <x-auth-header
                :title="__('Set a new password')"
                :description="__('Choose a strong password to secure your institutional account')"
            />
        </div>

        {{-- Session Status --}}
        <x-auth-session-status class="text-center" :status="session('status')" />

        {{-- Validation / Token Error Banner --}}
        @if ($errors->any())
            <div
                role="alert"
                class="flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50/90 px-3.5 py-2.5 text-xs text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200"
            >
                <flux:icon.exclamation-circle class="mt-0.5 size-4 shrink-0 text-rose-600 dark:text-rose-400" />
                <div class="space-y-0.5">
                    <p class="font-bold">{{ __('Unable to reset password') }}</p>
                    <p class="text-[11px] leading-relaxed text-rose-700/90 dark:text-rose-300/90">
                        {{ $errors->first() }}
                    </p>
                </div>
            </div>
        @endif

        {{-- Reset Password Form --}}
        <form
            method="POST"
            action="{{ route('password.update') }}"
            x-data="{
                submitting: false,
                password: '',
                confirmPassword: '',
                get hasMinLength() { return this.password.length >= 8; },
                get passwordsMatch() { return this.confirmPassword.length > 0 && this.password === this.confirmPassword; }
            }"
            @submit="submitting = true"
            @pageshow.window="submitting = false"
            class="flex flex-col gap-4"
        >
            @csrf

            {{-- Password Reset Token --}}
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            {{-- Email Address --}}
            <flux:input
                name="email"
                :value="old('email', request('email'))"
                :label="__('Institutional Email')"
                type="email"
                icon="envelope"
                required
                autocomplete="email"
                placeholder="name@bma.ac.ke"
            />

            {{-- New Password --}}
            <div class="space-y-1.5">
                <flux:input
                    name="password"
                    x-model="password"
                    :label="__('New Password')"
                    type="password"
                    icon="lock-closed"
                    required
                    autofocus
                    autocomplete="new-password"
                    :placeholder="__('Create a new password')"
                    passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                    viewable
                />
            </div>

            {{-- Confirm New Password --}}
            <div class="space-y-1.5">
                <flux:input
                    name="password_confirmation"
                    x-model="confirmPassword"
                    :label="__('Confirm New Password')"
                    type="password"
                    icon="lock-closed"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Re-enter your new password')"
                    passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                    viewable
                />

                {{-- Live Password Check Indicators --}}
                <div
                    x-show="password.length > 0 || confirmPassword.length > 0"
                    x-cloak
                    class="flex flex-wrap items-center gap-3 pt-1 text-[11px]"
                >
                    <span
                        class="inline-flex items-center gap-1 font-medium transition-colors"
                        :class="hasMinLength ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 dark:text-neutral-500'"
                    >
                        <flux:icon.check-circle class="size-3.5" />
                        <span>{{ __('8+ characters') }}</span>
                    </span>

                    <span
                        x-show="confirmPassword.length > 0"
                        class="inline-flex items-center gap-1 font-medium transition-colors"
                        :class="passwordsMatch ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'"
                    >
                        <flux:icon.check-circle x-show="passwordsMatch" class="size-3.5" />
                        <flux:icon.x-circle x-show="!passwordsMatch" class="size-3.5" />
                        <span x-text="passwordsMatch ? '{{ __('Passwords match') }}' : '{{ __('Passwords do not match') }}'"></span>
                    </span>
                </div>
            </div>

            {{-- Submit Button --}}
            <flux:button
                type="submit"
                variant="primary"
                x-bind:disabled="submitting"
                class="mt-1 w-full cursor-pointer bg-[#073B65] font-bold text-white shadow-sm transition hover:bg-[#075985] focus:ring-2 focus:ring-[#019ed5]/40 disabled:cursor-not-allowed disabled:opacity-75"
                data-test="reset-password-button"
            >
                <span x-show="!submitting" class="inline-flex items-center justify-center gap-2">
                    <span>{{ __('Update Password') }}</span>
                    <flux:icon.arrow-right class="size-4 text-[#F4C542]" />
                </span>

                <span x-show="submitting" x-cloak class="inline-flex items-center justify-center gap-2">
                    <flux:icon.arrow-path class="size-4 animate-spin text-[#F4C542]" />
                    <span>{{ __('Updating password...') }}</span>
                </span>
            </flux:button>
        </form>

        {{-- Back to Sign In Footer --}}
        @if (Route::has('login'))
            <div class="border-t border-slate-200/80 pt-4 text-center dark:border-neutral-800">
                <flux:link
                    :href="route('login')"
                    wire:navigate
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#019ed5] transition hover:text-[#073B65] dark:text-sky-400 dark:hover:text-sky-300"
                >
                    <flux:icon.arrow-left class="size-3.5" />
                    <span>{{ __('Back to sign in') }}</span>
                </flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>