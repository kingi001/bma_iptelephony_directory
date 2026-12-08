<x-layouts::auth :title="__('Reset password')">
    <div class="relative flex flex-col gap-3">
        {{-- Top Brand Accent Rule --}}
        <div class="mx-auto h-1 w-16 rounded-full bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

        {{-- Institutional Security Badge & Header --}}
        <div class="flex flex-col items-center text-center">
            <div
                class="mb-1.5 inline-flex items-center gap-1.5 rounded-full border border-sky-200/90 bg-sky-50/90 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#073B65] dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300"
            >
                <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                <flux:icon.key class="size-3 text-[#019ed5]" />
                <span>{{ __('Credential Recovery · Staff Portal') }}</span>
            </div>

            <x-auth-header
                :title="__('Set a new password')"
                :description="__('Enter a strong password to secure your institutional account')"
            />
        </div>

        {{-- Session Status --}}
        <x-auth-session-status class="text-center text-xs" :status="session('status')" />

        {{-- Validation / Token Error Banner --}}
        @if ($errors->any())
            <div
                role="alert"
                class="flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50/95 px-3 py-2 text-xs text-rose-800 shadow-2xs dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200"
            >
                <flux:icon.exclamation-circle class="mt-0.5 size-4 shrink-0 text-rose-600 dark:text-rose-400" />
                <div class="space-y-0.5">
                    <p class="font-bold leading-tight">{{ __('Unable to reset password') }}</p>
                    <p class="text-[11px] leading-snug text-rose-700/90 dark:text-rose-300/90">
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
                get hasMixedCase() { return /[a-z]/.test(this.password) && /[A-Z]/.test(this.password); },
                get hasNumberOrSymbol() { return /[\d\W_]/.test(this.password); },
                get strengthScore() {
                    if (!this.password) return 0;
                    let score = 0;
                    if (this.hasMinLength) score++;
                    if (this.hasMixedCase) score++;
                    if (this.hasNumberOrSymbol) score++;
                    if (this.password.length >= 12) score++;
                    return score;
                },
                get strengthLabel() {
                    if (!this.password) return '';
                    if (this.strengthScore <= 1) return '{{ __('Weak') }}';
                    if (this.strengthScore === 2) return '{{ __('Fair') }}';
                    if (this.strengthScore === 3) return '{{ __('Strong') }}';
                    return '{{ __('Very strong') }}';
                },
                get strengthColor() {
                    if (this.strengthScore <= 1) return 'text-rose-600 dark:text-rose-400';
                    if (this.strengthScore === 2) return 'text-amber-600 dark:text-amber-400';
                    if (this.strengthScore === 3) return 'text-[#019ed5] dark:text-sky-400';
                    return 'text-emerald-600 dark:text-emerald-400';
                },
                get passwordsMatch() {
                    return this.confirmPassword.length > 0 && this.password === this.confirmPassword;
                }
            }"
            @submit="submitting = true"
            @pageshow.window="submitting = false"
            class="flex flex-col gap-2.5"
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

            {{-- New Password + Strength Meter & Requirement Chips --}}
            <div class="space-y-1">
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

                <div x-show="password.length > 0" x-cloak class="space-y-1.5 pt-0.5">
                    <div class="grid grid-cols-4 gap-1">
                        <div class="h-1 rounded-full transition-colors"
                            :class="strengthScore >= 1 ? (strengthScore <= 1 ? 'bg-rose-500' : (strengthScore === 2 ? 'bg-amber-500' : (strengthScore === 3 ? 'bg-[#019ed5]' : 'bg-emerald-500'))) : 'bg-slate-200 dark:bg-neutral-800'"></div>
                        <div class="h-1 rounded-full transition-colors"
                            :class="strengthScore >= 2 ? (strengthScore === 2 ? 'bg-amber-500' : (strengthScore === 3 ? 'bg-[#019ed5]' : 'bg-emerald-500')) : 'bg-slate-200 dark:bg-neutral-800'"></div>
                        <div class="h-1 rounded-full transition-colors"
                            :class="strengthScore >= 3 ? (strengthScore === 3 ? 'bg-[#019ed5]' : 'bg-emerald-500') : 'bg-slate-200 dark:bg-neutral-800'"></div>
                        <div class="h-1 rounded-full transition-colors"
                            :class="strengthScore >= 4 ? 'bg-emerald-500' : 'bg-slate-200 dark:bg-neutral-800'"></div>
                    </div>

                    <div class="flex items-center justify-between text-[10px]">
                        <span class="font-bold" :class="strengthColor" x-text="strengthLabel"></span>
                        <div class="flex items-center gap-2 text-slate-500 dark:text-neutral-400">
                            <span :class="hasMinLength ? 'font-semibold text-emerald-600 dark:text-emerald-400' : ''">
                                {{ __('8+ chars') }}
                            </span>
                            <span>·</span>
                            <span :class="hasMixedCase ? 'font-semibold text-emerald-600 dark:text-emerald-400' : ''">
                                {{ __('A/a') }}
                            </span>
                            <span>·</span>
                            <span :class="hasNumberOrSymbol ? 'font-semibold text-emerald-600 dark:text-emerald-400' : ''">
                                {{ __('0-9/#') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Confirm New Password + Match Indicator --}}
            <div class="space-y-1">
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

                <div
                    x-show="confirmPassword.length > 0"
                    x-cloak
                    class="flex items-center gap-1 pt-0.5 text-[11px] font-semibold transition-colors"
                    :class="passwordsMatch ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'"
                >
                    <flux:icon.check-circle x-show="passwordsMatch" class="size-3.5" />
                    <flux:icon.x-circle x-show="!passwordsMatch" class="size-3.5" />
                    <span x-text="passwordsMatch ? '{{ __('Passwords match') }}' : '{{ __('Passwords do not match') }}'"></span>
                </div>
            </div>

            {{-- Submit Button --}}
            <flux:button
                type="submit"
                variant="primary"
                x-bind:disabled="submitting"
                class="mt-0.5 w-full cursor-pointer bg-[#073B65] font-bold text-white shadow-sm transition hover:bg-[#075985] focus:ring-2 focus:ring-[#019ed5]/40 disabled:cursor-not-allowed disabled:opacity-75"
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
            <div class="border-t border-slate-200/80 pt-2.5 text-center dark:border-neutral-800">
                <flux:link
                    :href="route('login')"
                    wire:navigate
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-[#073B65] transition hover:text-[#019ed5] dark:text-sky-400 dark:hover:text-sky-300"
                >
                    <flux:icon.arrow-left class="size-3.5 text-[#019ed5]" />
                    <span>{{ __('Back to sign in') }}</span>
                </flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>