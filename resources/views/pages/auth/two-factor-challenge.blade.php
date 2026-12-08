<x-layouts::auth :title="__('Two-factor authentication')">
    <div
        class="flex flex-col gap-5"
        x-cloak
        x-data="{
            showRecoveryInput: @js($errors->has('recovery_code')),
            submitting: false,
            code: '',
            recovery_code: '',
            focusOtp() {
                this.$nextTick(() => this.$refs.otp?.querySelector('input')?.focus());
            },
            init() {
                if (! this.showRecoveryInput) {
                    this.focusOtp();
                } else {
                    this.$nextTick(() => this.$refs.recovery_code?.focus());
                }
            },
            toggleInput() {
                this.showRecoveryInput = !this.showRecoveryInput;
                this.code = '';
                this.recovery_code = '';

                this.$nextTick(() => {
                    this.showRecoveryInput
                        ? this.$refs.recovery_code?.focus()
                        : this.focusOtp();
                });
            },
        }"
        @pageshow.window="submitting = false"
    >
        {{-- Institutional Security Badge & Dynamic Header --}}
        <div class="flex flex-col items-center text-center">
            <div
                class="mb-3 inline-flex items-center gap-1.5 rounded-full border border-sky-200/80 bg-sky-50/90 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#073B65] dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300"
            >
                <flux:icon.shield-check class="size-3.5 text-[#019ed5]" />
                {{ __('Two-Factor Security Verification') }}
            </div>

            <div x-show="!showRecoveryInput">
                <x-auth-header
                    :title="__('Verify your identity')"
                    :description="__('Enter the 6-digit verification code from your authenticator app')"
                />
            </div>

            <div x-show="showRecoveryInput" x-cloak>
                <x-auth-header
                    :title="__('Use a recovery code')"
                    :description="__('Enter one of your emergency single-use recovery codes to regain access')"
                />
            </div>
        </div>

        {{-- Error Alert Banner (Catches both OTP `code` and `recovery_code` errors) --}}
        @if ($errors->any())
            <div
                role="alert"
                class="flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50/90 px-3.5 py-2.5 text-xs text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200"
            >
                <flux:icon.exclamation-circle class="mt-0.5 size-4 shrink-0 text-rose-600 dark:text-rose-400" />
                <div class="space-y-0.5">
                    <p class="font-bold">{{ __('Verification failed') }}</p>
                    <p class="text-[11px] leading-relaxed text-rose-700/90 dark:text-rose-300/90">
                        {{ $errors->first() }}
                    </p>
                </div>
            </div>
        @endif

        {{-- 2FA Challenge Form --}}
        <form
            method="POST"
            action="{{ route('two-factor.login.store') }}"
            @submit="submitting = true"
            class="flex flex-col gap-5"
        >
            @csrf

            {{-- Mode 1: 6-Digit Authenticator OTP --}}
            <div x-show="!showRecoveryInput" class="space-y-2">
                <div
                    class="flex flex-col items-center justify-center rounded-xl border border-slate-200/80 bg-slate-50/70 px-4 py-5 dark:border-neutral-800 dark:bg-neutral-950/50"
                    x-ref="otp"
                >
                    <flux:otp
                        x-model="code"
                        length="6"
                        name="code"
                        label="OTP Code"
                        label:sr-only
                        class="mx-auto"
                    />

                    <p class="mt-3 text-[11px] text-slate-500 dark:text-neutral-400">
                        {{ __('Codes refresh every 30 seconds in your authenticator app.') }}
                    </p>
                </div>

                @error('code')
                    <p class="text-center text-xs font-semibold text-rose-600 dark:text-rose-400">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Mode 2: Emergency Recovery Code --}}
            <div x-show="showRecoveryInput" x-cloak class="space-y-2">
                <flux:input
                    type="text"
                    name="recovery_code"
                    :label="__('Emergency Recovery Code')"
                    icon="key"
                    x-ref="recovery_code"
                    x-bind:required="showRecoveryInput"
                    x-bind:disabled="!showRecoveryInput"
                    autocomplete="one-time-code"
                    placeholder="xxxxx-xxxxx"
                    class="font-mono"
                    x-model="recovery_code"
                />

                @error('recovery_code')
                    <p class="text-xs font-semibold text-rose-600 dark:text-rose-400">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Submit Button --}}
            <flux:button
                variant="primary"
                type="submit"
                x-bind:disabled="submitting"
                class="w-full cursor-pointer bg-[#073B65] font-bold text-white shadow-sm transition hover:bg-[#075985] focus:ring-2 focus:ring-[#019ed5]/40 disabled:cursor-not-allowed disabled:opacity-75"
            >
                <span x-show="!submitting" class="inline-flex items-center justify-center gap-2">
                    <span>{{ __('Verify & Continue') }}</span>
                    <flux:icon.arrow-right class="size-4 text-[#F4C542]" />
                </span>

                <span x-show="submitting" x-cloak class="inline-flex items-center justify-center gap-2">
                    <flux:icon.arrow-path class="size-4 animate-spin text-[#F4C542]" />
                    <span>{{ __('Verifying...') }}</span>
                </span>
            </flux:button>
        </form>

        {{-- Mode Switcher & Back to Login --}}
        <div class="flex flex-col items-center gap-3 border-t border-slate-200/80 pt-4 text-center dark:border-neutral-800">
            <button
                type="button"
                @click="toggleInput()"
                class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-bold text-[#019ed5] transition hover:text-[#073B65] focus:outline-none dark:text-sky-400 dark:hover:text-sky-300"
            >
                <flux:icon.key x-show="!showRecoveryInput" class="size-3.5" />
                <flux:icon.device-phone-mobile x-show="showRecoveryInput" x-cloak class="size-3.5" />

                <span x-show="!showRecoveryInput">{{ __('Lost access to your authenticator? Use a recovery code') }}</span>
                <span x-show="showRecoveryInput" x-cloak>{{ __('Back to 6-digit authenticator code') }}</span>
            </button>

            @if (Route::has('login'))
                <flux:link
                    :href="route('login')"
                    wire:navigate
                    class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500 hover:text-slate-800 dark:text-neutral-400 dark:hover:text-neutral-200"
                >
                    <flux:icon.arrow-left class="size-3" />
                    <span>{{ __('Return to sign in') }}</span>
                </flux:link>
            @endif
        </div>
    </div>
</x-layouts::auth>