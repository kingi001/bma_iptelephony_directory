<?php

use App\Concerns\PasswordValidationRules;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Laravel\Passkeys\Actions\DeletePasskey;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Security settings')] class extends Component {
    use PasswordValidationRules;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public bool $canManageTwoFactor;
    public bool $twoFactorEnabled = false;
    public bool $requiresConfirmation = false;

    #[Locked]
    public bool $canManagePasskeys = false;

    #[Locked]
    public array $passkeys = [];

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $deletingPasskeyId = null;

    #[Locked]
    public string $deletingPasskeyName = '';

    public function mount(DisableTwoFactorAuthentication $disableTwoFactorAuthentication): void
    {
        $this->canManageTwoFactor = Features::canManageTwoFactorAuthentication();

        if ($this->canManageTwoFactor) {
            if (Fortify::confirmsTwoFactorAuthentication() && is_null(Auth::user()->two_factor_confirmed_at)) {
                $disableTwoFactorAuthentication(Auth::user());
            }

            $this->twoFactorEnabled = Auth::user()->hasEnabledTwoFactorAuthentication();
            $this->requiresConfirmation = Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm');
        }

        $this->canManagePasskeys = Features::canManagePasskeys();

        if ($this->canManagePasskeys) {
            $this->loadPasskeys();
        }
    }

    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => $this->currentPasswordRules(),
                'password' => $this->passwordRules(),
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => $validated['password'],
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        Flux::toast(variant: 'success', text: __('Password updated.'));
    }

    public function loadPasskeys(): void
    {
        $this->passkeys = Auth::user()->passkeys()
            ->select(['id', 'name', 'credential', 'created_at', 'last_used_at'])
            ->latest()
            ->get()
            ->map(fn ($passkey) => [
                'id' => $passkey->id,
                'name' => $passkey->name,
                'authenticator' => $passkey->authenticator,
                'created_at_diff' => $passkey->created_at?->diffForHumans(),
                'last_used_at_diff' => $passkey->last_used_at?->diffForHumans(),
            ])
            ->toArray();
    }

    public function confirmDelete(int $passkeyId): void
    {
        $passkey = Auth::user()->passkeys()->findOrFail($passkeyId);

        $this->deletingPasskeyId = $passkey->id;
        $this->deletingPasskeyName = $passkey->name;
        $this->showDeleteModal = true;
    }

    public function deletePasskey(DeletePasskey $deletePasskey): void
    {
        if (! $this->deletingPasskeyId) {
            return;
        }

        $passkey = Auth::user()->passkeys()->findOrFail($this->deletingPasskeyId);

        $deletePasskey(Auth::user(), $passkey);

        $this->closeDeleteModal();
        $this->loadPasskeys();

        Flux::toast(variant: 'success', text: __('Passkey removed.'));
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->deletingPasskeyId = null;
        $this->deletingPasskeyName = '';
    }

    #[On('two-factor-enabled')]
    public function onTwoFactorEnabled(): void
    {
        $this->twoFactorEnabled = true;
        Flux::toast(variant: 'success', text: __('Two-factor authentication enabled.'));
    }

    public function disable(DisableTwoFactorAuthentication $disableTwoFactorAuthentication): void
    {
        $disableTwoFactorAuthentication(Auth::user());

        $this->twoFactorEnabled = false;
        Flux::toast(variant: 'success', text: __('Two-factor authentication disabled.'));
    }
}; ?>

<div class="min-h-screen bg-slate-50/80 dark:bg-neutral-950">
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-8 lg:px-10">
        {{-- Standalone Security Header --}}
        <header class="relative rounded-2xl border border-slate-200/90 bg-white shadow-2xs dark:border-neutral-800 dark:bg-neutral-900">
            <div class="h-1 w-full rounded-t-2xl bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

            <div class="flex flex-col justify-between gap-4 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                <div class="min-w-0">
                    <div class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#075985] dark:text-sky-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                        {{ __('Bandari Maritime Academy · Account Protection') }}
                    </div>
                    <h1 class="mt-0.5 text-lg font-extrabold tracking-tight text-[#073B65] sm:text-xl dark:text-white">
                        {{ __('Security & Authentication') }}
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-neutral-400">
                        {{ __('Manage password credentials, two-factor verification, and hardware or device passkeys.') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    @if (Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}" wire:navigate
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-[#073B65] shadow-2xs transition hover:border-[#019ed5] hover:bg-sky-50/70 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-100 dark:hover:border-sky-500">
                            <flux:icon.arrow-left class="size-3.5 text-[#019ed5]" />
                            <span>{{ __('Dashboard') }}</span>
                        </a>
                    @endif

                    <a href="/settings/profile" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#073B65] px-3.5 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#075985]">
                        <flux:icon.user class="size-3.5 text-[#F4C542]" />
                        <span>{{ __('Profile') }}</span>
                    </a>
                </div>
            </div>
        </header>

        {{-- Two-Column Command Layout: Sticky Summary Rail + Security Modules --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            {{-- Left Rail: Security Posture & Section Jump Links --}}
            <aside class="space-y-4 lg:sticky lg:top-6 lg:col-span-4">
                <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs dark:border-neutral-800 dark:bg-neutral-900">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-neutral-500">
                            {{ __('Security Posture') }}
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-2.5 py-0.5 text-[10px] font-bold text-[#073B65] dark:bg-sky-950/60 dark:text-sky-300">
                            <flux:icon.shield-check class="size-3 text-[#019ed5]" />
                            {{ __('Active') }}
                        </span>
                    </div>

                    <div class="mt-4 divide-y divide-slate-100 text-xs dark:divide-neutral-800">
                        <div class="flex items-center justify-between py-2.5">
                            <span class="font-medium text-slate-600 dark:text-neutral-300">{{ __('Password') }}</span>
                            <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400">
                                {{ __('Protected') }}
                            </span>
                        </div>

                        @if ($canManageTwoFactor)
                            <div class="flex items-center justify-between py-2.5">
                                <span class="font-medium text-slate-600 dark:text-neutral-300">{{ __('Two-Factor (TOTP)') }}</span>
                                @if ($twoFactorEnabled)
                                    <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400">
                                        {{ __('Enabled') }}
                                    </span>
                                @else
                                    <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[11px] font-bold text-amber-700 dark:bg-amber-950/50 dark:text-amber-400">
                                        {{ __('Not enabled') }}
                                    </span>
                                @endif
                            </div>
                        @endif

                        @if ($canManagePasskeys)
                            <div class="flex items-center justify-between py-2.5">
                                <span class="font-medium text-slate-600 dark:text-neutral-300">{{ __('Passkeys') }}</span>
                                <span class="font-mono text-xs font-extrabold text-[#073B65] dark:text-sky-300">
                                    {{ count($passkeys) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Quick Section Anchors --}}
                    <nav aria-label="{{ __('Security sections') }}" class="mt-4 space-y-1 border-t border-slate-100 pt-4 dark:border-neutral-800">
                        <a href="#security-password"
                            class="flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-sky-50 hover:text-[#073B65] dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-white">
                            <span class="flex items-center gap-2">
                                <flux:icon.lock-closed class="size-3.5 text-[#019ed5]" />
                                <span>{{ __('Password') }}</span>
                            </span>
                            <flux:icon.chevron-right class="size-3.5 text-slate-400" />
                        </a>

                        @if ($canManageTwoFactor)
                            <a href="#security-2fa"
                                class="flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-sky-50 hover:text-[#073B65] dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-white">
                                <span class="flex items-center gap-2">
                                    <flux:icon.device-phone-mobile class="size-3.5 text-[#019ed5]" />
                                    <span>{{ __('Two-Factor Authentication') }}</span>
                                </span>
                                <flux:icon.chevron-right class="size-3.5 text-slate-400" />
                            </a>
                        @endif

                        @if ($canManagePasskeys)
                            <a href="#security-passkeys"
                                class="flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-sky-50 hover:text-[#073B65] dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-white">
                                <span class="flex items-center gap-2">
                                    <flux:icon.key class="size-3.5 text-[#019ed5]" />
                                    <span>{{ __('Passkeys') }}</span>
                                </span>
                                <flux:icon.chevron-right class="size-3.5 text-slate-400" />
                            </a>
                        @endif
                    </nav>
                </div>
            </aside>

            {{-- Right Column: Security Cards --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- 1. Update Password Card --}}
                <section id="security-password" class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-2xs dark:border-neutral-800 dark:bg-neutral-900">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-4 dark:border-neutral-800 dark:bg-neutral-900/60">
                        <div>
                            <h2 class="text-sm font-extrabold text-[#073B65] dark:text-white">
                                {{ __('Update password') }}
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-neutral-400">
                                {{ __('Use a long, unique password that is not shared with other services.') }}
                            </p>
                        </div>
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#073B65]/10 text-[#073B65] dark:bg-sky-950/60 dark:text-sky-300">
                            <flux:icon.lock-closed class="size-4" />
                        </span>
                    </div>

                    <form method="POST" wire:submit="updatePassword" class="space-y-4 p-6">
                        <flux:input
                            wire:model="current_password"
                            :label="__('Current password')"
                            type="password"
                            icon="lock-closed"
                            required
                            autocomplete="current-password"
                            viewable
                        />

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <flux:input
                                wire:model="password"
                                :label="__('New password')"
                                type="password"
                                icon="key"
                                required
                                autocomplete="new-password"
                                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                                viewable
                            />

                            <flux:input
                                wire:model="password_confirmation"
                                :label="__('Confirm new password')"
                                type="password"
                                icon="key"
                                required
                                autocomplete="new-password"
                                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                                viewable
                            />
                        </div>

                        <div class="flex items-center justify-end border-t border-slate-100 pt-4 dark:border-neutral-800">
                            <flux:button
                                variant="primary"
                                type="submit"
                                wire:loading.attr="disabled"
                                wire:target="updatePassword"
                                class="cursor-pointer bg-[#073B65] font-bold text-white hover:bg-[#075985]"
                                data-test="update-password-button"
                            >
                                <span wire:loading.remove wire:target="updatePassword">{{ __('Save password') }}</span>
                                <span wire:loading wire:target="updatePassword">{{ __('Saving...') }}</span>
                            </flux:button>
                        </div>
                    </form>
                </section>

                {{-- 2. Two-Factor Authentication Card --}}
                @if ($canManageTwoFactor)
                    <section id="security-2fa" class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-2xs dark:border-neutral-800 dark:bg-neutral-900">
                        <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-4 dark:border-neutral-800 dark:bg-neutral-900/60">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h2 class="text-sm font-extrabold text-[#073B65] dark:text-white">
                                        {{ __('Two-factor authentication') }}
                                    </h2>
                                    @if ($twoFactorEnabled)
                                        <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                            {{ __('Enabled') }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-neutral-400">
                                    {{ __('Require a time-based 6-digit code from your authenticator app during sign-in.') }}
                                </p>
                            </div>
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#019ed5]/15 text-[#075985] dark:bg-sky-950/60 dark:text-sky-300">
                                <flux:icon.device-phone-mobile class="size-4" />
                            </span>
                        </div>

                        <div class="p-6 text-sm" wire:cloak>
                            @if ($twoFactorEnabled)
                                <div class="space-y-5">
                                    <div class="flex flex-col justify-between gap-4 rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-4 sm:flex-row sm:items-center dark:border-emerald-900/50 dark:bg-emerald-950/20">
                                        <div class="space-y-1">
                                            <p class="text-xs font-bold text-emerald-900 dark:text-emerald-200">
                                                {{ __('Authenticator app is active') }}
                                            </p>
                                            <p class="text-xs text-emerald-800/80 dark:text-emerald-300/80">
                                                {{ __('Your account requires a verification code from your TOTP authenticator app at sign-in.') }}
                                            </p>
                                        </div>

                                        <flux:button
                                            variant="danger"
                                            size="sm"
                                            wire:click="disable"
                                            wire:loading.attr="disabled"
                                            wire:target="disable"
                                            class="shrink-0 cursor-pointer"
                                        >
                                            {{ __('Disable 2FA') }}
                                        </flux:button>
                                    </div>

                                    <livewire:pages::settings.two-factor.recovery-codes :$requiresConfirmation />
                                </div>
                            @else
                                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                    <flux:text variant="subtle" class="max-w-lg text-xs leading-relaxed">
                                        {{ __('Add an extra layer of protection to your account. Once enabled, sign-in requests will ask for a rotating 6-digit code from your authenticator app.') }}
                                    </flux:text>

                                    <flux:modal.trigger name="two-factor-setup-modal">
                                        <flux:button
                                            variant="primary"
                                            wire:click="$dispatch('start-two-factor-setup')"
                                            class="shrink-0 cursor-pointer bg-[#073B65] font-bold text-white hover:bg-[#075985]"
                                        >
                                            {{ __('Enable 2FA') }}
                                        </flux:button>
                                    </flux:modal.trigger>

                                    <livewire:pages::settings.two-factor-setup-modal :requires-confirmation="$requiresConfirmation" />
                                </div>
                            @endif
                        </div>
                    </section>
                @endif

                {{-- 3. Passkeys Card --}}
                @if ($canManagePasskeys)
                    <section id="security-passkeys" class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-2xs dark:border-neutral-800 dark:bg-neutral-900">
                        <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-4 dark:border-neutral-800 dark:bg-neutral-900/60">
                            <div>
                                <h2 class="text-sm font-extrabold text-[#073B65] dark:text-white">
                                    {{ __('Passkeys') }}
                                </h2>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-neutral-400">
                                    {{ __('Sign in swiftly using biometrics, device PIN, or a hardware security key.') }}
                                </p>
                            </div>
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#F4C542]/25 text-[#073B65] dark:bg-amber-950/50 dark:text-amber-300">
                                <flux:icon.key class="size-4" />
                            </span>
                        </div>

                        <div class="space-y-5 p-6 text-sm" wire:cloak>
                            <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-neutral-800">
                                @forelse ($passkeys as $passkey)
                                    <div class="flex items-center justify-between gap-4 p-4 transition hover:bg-slate-50/70 dark:hover:bg-neutral-800/40 {{ ! $loop->last ? 'border-b border-slate-200 dark:border-neutral-800' : '' }}">
                                        <div class="flex min-w-0 items-center gap-3.5">
                                            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-[#019ed5] dark:bg-sky-950/60 dark:text-sky-400">
                                                <flux:icon.key class="size-5" />
                                            </div>

                                            <div class="min-w-0 space-y-1">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <p class="truncate text-xs font-bold text-slate-900 dark:text-white">
                                                        {{ $passkey['name'] }}
                                                    </p>
                                                    @if ($passkey['authenticator'])
                                                        <flux:badge size="sm">{{ $passkey['authenticator'] }}</flux:badge>
                                                    @endif
                                                </div>
                                                <p class="text-[11px] text-slate-500 dark:text-neutral-400">
                                                    {{ __('Added :time', ['time' => $passkey['created_at_diff']]) }}
                                                    @if ($passkey['last_used_at_diff'])
                                                        <span class="mx-1 opacity-50">·</span>
                                                        {{ __('Last used :time', ['time' => $passkey['last_used_at_diff']]) }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                        <flux:button
                                            variant="ghost"
                                            size="sm"
                                            icon="trash"
                                            icon:variant="outline"
                                            wire:click="confirmDelete({{ $passkey['id'] }})"
                                            class="shrink-0 cursor-pointer text-rose-600 hover:bg-rose-50 hover:text-rose-700 dark:hover:bg-rose-950/50"
                                        />
                                    </div>
                                @empty
                                    <div class="px-6 py-8 text-center">
                                        <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-neutral-800 dark:text-neutral-500">
                                            <flux:icon.key class="size-6" />
                                        </div>
                                        <p class="text-xs font-bold text-slate-800 dark:text-neutral-200">
                                            {{ __('No passkeys registered yet') }}
                                        </p>
                                        <flux:text class="mt-1 text-xs">
                                            {{ __('Register a passkey below for fast, phishing-resistant sign-in.') }}
                                        </flux:text>
                                    </div>
                                @endforelse
                            </div>

                            <x-passkey-registration />
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </div>

    {{-- Remove Passkey Confirmation Modal --}}
    <flux:modal
        name="delete-passkey-modal"
        class="max-w-md md:min-w-md"
        @close="closeDeleteModal"
        wire:model="showDeleteModal"
    >
        <div class="space-y-5">
            <div class="flex items-start gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400">
                    <flux:icon.exclamation-triangle class="size-5" />
                </span>
                <div class="space-y-1">
                    <flux:heading size="lg">{{ __('Remove passkey') }}</flux:heading>
                    <flux:text class="text-xs leading-relaxed">
                        {{ __('Are you sure you want to remove ":name"? You will no longer be able to sign in using this passkey.', ['name' => $deletingPasskeyName]) }}
                    </flux:text>
                </div>
            </div>

            <div class="flex justify-end gap-2.5 border-t border-slate-100 pt-4 dark:border-neutral-800">
                <flux:button
                    variant="outline"
                    wire:click="closeDeleteModal"
                    class="cursor-pointer"
                >
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button
                    variant="danger"
                    wire:click="deletePasskey"
                    wire:loading.attr="disabled"
                    wire:target="deletePasskey"
                    class="cursor-pointer"
                >
                    <span wire:loading.remove wire:target="deletePasskey">{{ __('Remove passkey') }}</span>
                    <span wire:loading wire:target="deletePasskey">{{ __('Removing...') }}</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>