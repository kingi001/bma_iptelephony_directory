<?php

use App\Concerns\ProfileValidationRules;
use Flux\Flux;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;

    public string $name = '';
    public string $email = '';

    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }

    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return ! Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }
}; ?>

<div class="min-h-screen bg-slate-50/80 dark:bg-neutral-950">
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-8 lg:px-10">
        {{-- Standalone Profile Header --}}
        <header class="relative rounded-2xl border border-slate-200/90 bg-white shadow-2xs dark:border-neutral-800 dark:bg-neutral-900">
            <div class="h-1 w-full rounded-t-2xl bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

            <div class="flex flex-col justify-between gap-4 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                <div class="min-w-0">
                    <div class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#075985] dark:text-sky-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                        {{ __('Bandari Maritime Academy · Identity & Account') }}
                    </div>
                    <h1 class="mt-0.5 text-lg font-extrabold tracking-tight text-[#073B65] sm:text-xl dark:text-white">
                        {{ __('Profile Settings') }}
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-neutral-400">
                        {{ __('Update your display name, institutional email address, and account status.') }}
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

                    <a href="/settings/security" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#073B65] px-3.5 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#075985]">
                        <flux:icon.shield-check class="size-3.5 text-[#F4C542]" />
                        <span>{{ __('Security') }}</span>
                    </a>
                </div>
            </div>
        </header>

        {{-- Two-Column Layout: Sticky Account Rail + Profile Modules --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            {{-- Left Rail: Account Summary & Jump Links --}}
            <aside class="space-y-4 lg:sticky lg:top-6 lg:col-span-4">
                <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs dark:border-neutral-800 dark:bg-neutral-900">
                    <div class="flex items-center gap-3.5">
                        <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#073B65] to-[#019ed5] text-sm font-extrabold text-white shadow-2xs">
                            {{ Str::of($name ?: Auth::user()->name)->explode(' ')->take(2)->map(fn ($part) => Str::substr($part, 0, 1))->implode('') }}
                        </div>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-extrabold text-[#073B65] dark:text-white">
                                {{ $name ?: Auth::user()->name }}
                            </p>
                            <p class="truncate text-xs text-slate-500 dark:text-neutral-400">
                                {{ $email ?: Auth::user()->email }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 divide-y divide-slate-100 border-t border-slate-100 text-xs dark:divide-neutral-800 dark:border-neutral-800">
                        <div class="flex items-center justify-between py-2.5">
                            <span class="font-medium text-slate-600 dark:text-neutral-300">{{ __('Email Status') }}</span>
                            @if ($this->hasUnverifiedEmail)
                                <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[11px] font-bold text-amber-700 dark:bg-amber-950/50 dark:text-amber-400">
                                    {{ __('Unverified') }}
                                </span>
                            @else
                                <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400">
                                    {{ __('Verified') }}
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between py-2.5">
                            <span class="font-medium text-slate-600 dark:text-neutral-300">{{ __('Portal Role') }}</span>
                            <span class="rounded-md bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-[#073B65] dark:bg-sky-950/60 dark:text-sky-300">
                                {{ __('Directory User') }}
                            </span>
                        </div>
                    </div>

                    <nav aria-label="{{ __('Profile sections') }}" class="mt-3 space-y-1 border-t border-slate-100 pt-3 dark:border-neutral-800">
                        <a href="#profile-details"
                            class="flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-sky-50 hover:text-[#073B65] dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-white">
                            <span class="flex items-center gap-2">
                                <flux:icon.user class="size-3.5 text-[#019ed5]" />
                                <span>{{ __('Profile Information') }}</span>
                            </span>
                            <flux:icon.chevron-right class="size-3.5 text-slate-400" />
                        </a>

                        @if ($this->showDeleteUser)
                            <a href="#profile-danger-zone"
                                class="flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-rose-50 hover:text-rose-700 dark:text-neutral-300 dark:hover:bg-rose-950/40 dark:hover:text-rose-300">
                                <span class="flex items-center gap-2">
                                    <flux:icon.trash class="size-3.5 text-rose-500" />
                                    <span>{{ __('Delete Account') }}</span>
                                </span>
                                <flux:icon.chevron-right class="size-3.5 text-slate-400" />
                            </a>
                        @endif
                    </nav>
                </div>
            </aside>

            {{-- Right Column: Profile Form & Danger Zone --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- Profile Information Card --}}
                <section id="profile-details" class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-2xs dark:border-neutral-800 dark:bg-neutral-900">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-4 dark:border-neutral-800 dark:bg-neutral-900/60">
                        <div>
                            <h2 class="text-sm font-extrabold text-[#073B65] dark:text-white">
                                {{ __('Profile information') }}
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-neutral-400">
                                {{ __('Update your account name and institutional email address.') }}
                            </p>
                        </div>
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#073B65]/10 text-[#073B65] dark:bg-sky-950/60 dark:text-sky-300">
                            <flux:icon.user class="size-4" />
                        </span>
                    </div>

                    <form wire:submit="updateProfileInformation" class="space-y-5 p-6">
                        <flux:input
                            wire:model="name"
                            :label="__('Full name')"
                            type="text"
                            icon="user"
                            required
                            autofocus
                            autocomplete="name"
                        />

                        <div class="space-y-2">
                            <flux:input
                                wire:model="email"
                                :label="__('Email address')"
                                type="email"
                                icon="envelope"
                                required
                                autocomplete="email"
                            />

                            @if ($this->hasUnverifiedEmail)
                                <div class="rounded-xl border border-amber-200/90 bg-amber-50/70 p-3.5 text-xs dark:border-amber-900/60 dark:bg-amber-950/30">
                                    <div class="flex items-start gap-2.5">
                                        <flux:icon.exclamation-triangle class="mt-0.5 size-4 shrink-0 text-amber-600 dark:text-amber-400" />
                                        <div class="space-y-1">
                                            <p class="font-bold text-amber-900 dark:text-amber-200">
                                                {{ __('Your email address is unverified.') }}
                                            </p>
                                            <button
                                                type="button"
                                                wire:click="resendVerificationNotification"
                                                class="cursor-pointer font-bold text-[#019ed5] underline hover:text-[#073B65] dark:text-sky-400 dark:hover:text-sky-300"
                                            >
                                                {{ __('Click here to re-send the verification email.') }}
                                            </button>

                                            @if (session('status') === 'verification-link-sent')
                                                <p class="pt-1 font-semibold text-emerald-700 dark:text-emerald-400">
                                                    {{ __('A new verification link has been sent to your email address.') }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-end border-t border-slate-100 pt-4 dark:border-neutral-800">
                            <flux:button
                                variant="primary"
                                type="submit"
                                wire:loading.attr="disabled"
                                wire:target="updateProfileInformation"
                                class="cursor-pointer bg-[#073B65] font-bold text-white hover:bg-[#075985]"
                                data-test="update-profile-button"
                            >
                                <span wire:loading.remove wire:target="updateProfileInformation">{{ __('Save changes') }}</span>
                                <span wire:loading wire:target="updateProfileInformation">{{ __('Saving...') }}</span>
                            </flux:button>
                        </div>
                    </form>
                </section>

                {{-- Delete Account Card --}}
                @if ($this->showDeleteUser)
                    <section id="profile-danger-zone" class="overflow-hidden rounded-2xl border border-rose-200/80 bg-white shadow-2xs dark:border-rose-950/70 dark:bg-neutral-900">
                        <div class="p-6">
                            <livewire:pages::settings.delete-user-form />
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </div>
</div>