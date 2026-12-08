<?php

use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component {
    #[Locked]
    public bool $requiresConfirmation;

    #[Locked]
    public string $qrCodeSvg = '';

    #[Locked]
    public string $manualSetupKey = '';

    public bool $showVerificationStep = false;

    public bool $setupComplete = false;

    #[Validate('required|string|size:6', onUpdate: false)]
    public string $code = '';

    public function mount(bool $requiresConfirmation): void
    {
        $this->requiresConfirmation = $requiresConfirmation;
    }

    #[On('start-two-factor-setup')]
    public function startTwoFactorSetup(): void
    {
        if (auth()->user()->hasEnabledTwoFactorAuthentication()) {
            $this->dispatch('two-factor-enabled');

            return;
        }

        $enableTwoFactorAuthentication = app(EnableTwoFactorAuthentication::class);
        $enableTwoFactorAuthentication(auth()->user());

        $this->loadSetupData();
    }

    private function loadSetupData(): void
    {
        $user = auth()->user()?->fresh();

        try {
            if (! $user || ! $user->two_factor_secret) {
                throw new Exception('Two-factor setup secret is not available.');
            }

            $this->qrCodeSvg = $user->twoFactorQrCodeSvg();
            $this->manualSetupKey = decrypt($user->two_factor_secret);
        } catch (Exception) {
            $this->addError('setupData', 'Failed to fetch setup data.');

            $this->reset('qrCodeSvg', 'manualSetupKey');
        }
    }

    public function showVerificationIfNecessary(): void
    {
        if ($this->requiresConfirmation) {
            $this->showVerificationStep = true;

            $this->resetErrorBag();

            return;
        }

        $this->closeModal();
        $this->dispatch('two-factor-enabled');
    }

    public function confirmTwoFactor(ConfirmTwoFactorAuthentication $confirmTwoFactorAuthentication): void
    {
        $this->validate();

        $confirmTwoFactorAuthentication(auth()->user(), $this->code);

        $this->setupComplete = true;

        $this->closeModal();

        $this->dispatch('two-factor-enabled');
    }

    public function resetVerification(): void
    {
        $this->reset('code', 'showVerificationStep');

        $this->resetErrorBag();
    }

    public function closeModal(): void
    {
        $this->reset(
            'code',
            'manualSetupKey',
            'qrCodeSvg',
            'showVerificationStep',
            'setupComplete',
        );

        $this->resetErrorBag();
    }

    #[Computed]
    public function modalConfig(): array
    {
        if ($this->setupComplete) {
            return [
                'title' => __('Two-factor authentication enabled'),
                'description' => __('Two-factor authentication is now enabled. Scan the QR code or enter the setup key in your authenticator app.'),
                'buttonText' => __('Close'),
            ];
        }

        if ($this->showVerificationStep) {
            return [
                'title' => __('Verify authentication code'),
                'description' => __('Enter the 6-digit code from your authenticator app to activate 2FA.'),
                'buttonText' => __('Continue'),
            ];
        }

        return [
            'title' => __('Enable two-factor authentication'),
            'description' => __('Scan the QR code or enter the manual setup key in your authenticator app.'),
            'buttonText' => __('Continue'),
        ];
    }
}; ?>

<flux:modal
    name="two-factor-setup-modal"
    class="max-w-md md:min-w-md"
    @close="closeModal"
>
    <div class="space-y-6">
        {{-- Step Indicator & Header --}}
        <div class="flex flex-col items-center space-y-3 text-center">
            <div class="flex size-12 items-center justify-center rounded-2xl border border-sky-200/80 bg-sky-50 text-[#073B65] shadow-2xs dark:border-sky-800/60 dark:bg-sky-950/60 dark:text-sky-300">
                <flux:icon.qr-code x-show="!@js($showVerificationStep)" class="size-6 text-[#019ed5]" />
                <flux:icon.shield-check x-show="@js($showVerificationStep)" x-cloak class="size-6 text-emerald-600 dark:text-emerald-400" />
            </div>

            @if ($requiresConfirmation)
                <div class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:bg-neutral-800 dark:text-neutral-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                    {{ $showVerificationStep ? __('Step 2 of 2 · Confirm Code') : __('Step 1 of 2 · Scan Key') }}
                </div>
            @endif

            <div class="space-y-1">
                <flux:heading size="lg" class="font-extrabold text-[#073B65] dark:text-white">
                    {{ $this->modalConfig['title'] }}
                </flux:heading>
                <flux:text class="text-xs leading-relaxed">
                    {{ $this->modalConfig['description'] }}
                </flux:text>
            </div>
        </div>

        @if ($showVerificationStep)
            {{-- Step 2: 6-Digit Authenticator Verification --}}
            <div class="space-y-5">
                <div
                    class="flex flex-col items-center justify-center rounded-xl border border-slate-200/90 bg-slate-50/80 px-4 py-5 dark:border-neutral-800 dark:bg-neutral-950/50"
                    x-data
                    x-init="$nextTick(() => $el.querySelector('input')?.focus())"
                >
                    <flux:otp
                        name="code"
                        wire:model="code"
                        length="6"
                        label="OTP Code"
                        label:sr-only
                        class="mx-auto"
                    />

                    <p class="mt-3 text-[11px] text-slate-500 dark:text-neutral-400">
                        {{ __('Enter the current 6-digit code shown in your app.') }}
                    </p>
                </div>

                @error('code')
                    <div
                        role="alert"
                        class="flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50/90 px-3.5 py-2.5 text-xs font-semibold text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300"
                    >
                        <flux:icon.exclamation-circle class="size-4 shrink-0 text-rose-600 dark:text-rose-400" />
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                <div class="flex items-center gap-3 pt-1">
                    <flux:button
                        variant="outline"
                        class="flex-1 cursor-pointer"
                        wire:click="resetVerification"
                        wire:loading.attr="disabled"
                    >
                        {{ __('Back') }}
                    </flux:button>

                    <flux:button
                        variant="primary"
                        class="flex-1 cursor-pointer bg-[#073B65] font-bold text-white hover:bg-[#075985]"
                        wire:click="confirmTwoFactor"
                        wire:loading.attr="disabled"
                        wire:target="confirmTwoFactor"
                        x-bind:disabled="$wire.code.length < 6"
                    >
                        <span wire:loading.remove wire:target="confirmTwoFactor">{{ __('Confirm & Enable') }}</span>
                        <span wire:loading wire:target="confirmTwoFactor">{{ __('Verifying...') }}</span>
                    </flux:button>
                </div>
            </div>
        @else
            {{-- Step 1: QR Code & Manual Setup Key --}}
            @error('setupData')
                <flux:callout variant="danger" icon="x-circle" heading="{{ $message }}" />
            @enderror

            <div class="flex justify-center">
                <div class="relative flex aspect-square w-56 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs dark:border-neutral-700">
                    @empty($qrCodeSvg)
                        <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-slate-50 dark:bg-neutral-800/80">
                            <flux:icon.loading class="size-5 text-[#019ed5]" />
                            <span class="text-[11px] font-medium text-slate-500 dark:text-neutral-400">
                                {{ __('Generating QR code...') }}
                            </span>
                        </div>
                    @else
                        <div class="flex h-full w-full items-center justify-center [&>svg]:h-full [&>svg]:w-full">
                            {!! $qrCodeSvg !!}
                        </div>
                    @endempty
                </div>
            </div>

            {{-- Manual Setup Key Box --}}
            <div class="space-y-2">
                <div class="relative flex items-center justify-center">
                    <div class="h-px w-full bg-slate-200 dark:bg-neutral-800"></div>
                    <span class="shrink-0 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-neutral-500">
                        {{ __('Or enter setup key manually') }}
                    </span>
                    <div class="h-px w-full bg-slate-200 dark:bg-neutral-800"></div>
                </div>

                <div
                    x-data="{
                        copied: false,
                        async copy() {
                            const key = this.$refs.setupKeyInput?.value ?? '';
                            if (! key) return;

                            try {
                                await navigator.clipboard.writeText(key);
                                this.copied = true;
                                setTimeout(() => this.copied = false, 1800);
                            } catch (e) {
                                console.warn('Could not copy to clipboard');
                            }
                        }
                    }"
                >
                    <div class="flex items-stretch overflow-hidden rounded-xl border border-slate-200 bg-slate-50/70 transition focus-within:border-[#019ed5] focus-within:ring-2 focus-within:ring-[#019ed5]/20 dark:border-neutral-700 dark:bg-neutral-950/60">
                        @empty($manualSetupKey)
                            <div class="flex w-full items-center justify-center gap-2 py-3 text-xs text-slate-400">
                                <flux:icon.loading variant="mini" />
                                <span>{{ __('Loading secret key...') }}</span>
                            </div>
                        @else
                            <input
                                wire:key="manual-setup-key-{{ md5($manualSetupKey) }}"
                                x-ref="setupKeyInput"
                                type="text"
                                readonly
                                value="{{ $manualSetupKey }}"
                                aria-label="{{ __('Manual setup key') }}"
                                class="w-full bg-transparent px-3.5 py-2.5 font-mono text-xs font-bold tracking-wider text-slate-800 outline-none select-all dark:text-neutral-100"
                            />

                            <button
                                type="button"
                                @click="copy()"
                                :title="copied ? '{{ __('Copied') }}' : '{{ __('Copy setup key') }}'"
                                class="inline-flex cursor-pointer items-center gap-1.5 border-l border-slate-200 bg-white px-3.5 text-xs font-bold text-[#073B65] transition hover:bg-sky-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-sky-300 dark:hover:bg-neutral-800"
                            >
                                <flux:icon.document-duplicate x-show="!copied" variant="outline" class="size-4 text-[#019ed5]" />
                                <flux:icon.check x-show="copied" x-cloak variant="solid" class="size-4 text-emerald-600 dark:text-emerald-400" />
                                <span x-text="copied ? '{{ __('Copied') }}' : '{{ __('Copy') }}'"></span>
                            </button>
                        @endempty
                    </div>
                </div>
            </div>

            {{-- Primary Action Button --}}
            <div class="pt-1">
                <flux:button
                    :disabled="$errors->has('setupData') || empty($qrCodeSvg)"
                    variant="primary"
                    class="w-full cursor-pointer bg-[#073B65] font-bold text-white shadow-sm transition hover:bg-[#075985] focus:ring-2 focus:ring-[#019ed5]/40 disabled:cursor-not-allowed disabled:opacity-60"
                    wire:click="showVerificationIfNecessary"
                >
                    <span>{{ $this->modalConfig['buttonText'] }}</span>
                    <flux:icon.arrow-right class="ml-1.5 inline size-4 text-[#F4C542]" />
                </flux:button>
            </div>
        @endif
    </div>
</flux:modal>