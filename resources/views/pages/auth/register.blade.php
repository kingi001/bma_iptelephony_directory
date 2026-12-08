<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-5">
        {{-- Institutional Context Badge & Header --}}
        <div class="flex flex-col items-center text-center">
            <div
                class="mb-3 inline-flex items-center gap-1.5 rounded-full border border-sky-200/80 bg-sky-50/90 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#073B65] dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300"
            >
                <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                {{ __('Bandari Maritime Academy · Staff Enrollment') }}
            </div>

            <x-auth-header
                :title="__('Create your account')"
                :description="__('Register with your institutional details to access the directory portal')"
            />
        </div>

        {{-- Session Status --}}
        <x-auth-session-status class="text-center" :status="session('status')" />

        {{-- Validation Error Banner --}}
        @if ($errors->any())
            <div
                role="alert"
                class="flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50/90 px-3.5 py-2.5 text-xs text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200"
            >
                <flux:icon.exclamation-circle class="mt-0.5 size-4 shrink-0 text-rose-600 dark:text-rose-400" />
                <div class="space-y-0.5">
                    <p class="font-bold">{{ __('Registration could not be completed') }}</p>
                    <p class="text-[11px] leading-relaxed text-rose-700/90 dark:text-rose-300/90">
                        {{ $errors->first() }}
                    </p>
                </div>
            </div>
        @endif

        {{-- Registration Form --}}
        <form
            method="POST"
            action="{{ route('register.store') }}"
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

            {{-- Full Name --}}
            <flux:input
                name="name"
                :label="__('Full Name')"
                :value="old('name')"
                type="text"
                icon="user"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('e.g. Khamis Kingi Bahati')"
            />

            {{-- Institutional Email Address --}}
            <flux:input
                name="email"
                :label="__('Institutional Email')"
                :value="old('email')"
                type="email"
                icon="envelope"
                required
                autocomplete="email"
                placeholder="name@bma.ac.ke"
            />

            {{-- Password --}}
            <flux:input
                name="password"
                x-model="password"
                :label="__('Password')"
                type="password"
                icon="lock-closed"
                required
                autocomplete="new-password"
                :placeholder="__('Create a strong password')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            {{-- Confirm Password + Live Validation Hints --}}
            <div class="space-y-1.5">
                <flux:input
                    name="password_confirmation"
                    x-model="confirmPassword"
                    :label="__('Confirm Password')"
                    type="password"
                    icon="lock-closed"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Re-enter your password')"
                    passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                    viewable
                />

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
                data-test="register-user-button"
            >
                <span x-show="!submitting" class="inline-flex items-center justify-center gap-2">
                    <span>{{ __('Create account') }}</span>
                    <flux:icon.arrow-right class="size-4 text-[#F4C542]" />
                </span>

                <span x-show="submitting" x-cloak class="inline-flex items-center justify-center gap-2">
                    <flux:icon.arrow-path class="size-4 animate-spin text-[#F4C542]" />
                    <span>{{ __('Creating account...') }}</span>
                </span>
            </flux:button>
        </form>

        {{-- Sign In Footer --}}
        @if (Route::has('login'))
            <div class="border-t border-slate-200/80 pt-4 text-center text-xs text-slate-600 rtl:space-x-reverse dark:border-neutral-800 dark:text-neutral-400">
                <span>{{ __('Already have an account?') }}</span>
                <flux:link
                    class="font-bold text-[#073B65] hover:text-[#019ed5] dark:text-sky-400"
                    :href="route('login')"
                    wire:navigate
                >
                    {{ __('Sign in') }}
                </flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>