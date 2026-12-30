<x-layouts::app :title="__('Dashboard — Bandari Maritime Academy')">
    @php
        $loginToast = session()->pull('toast');
        $dashboardSteps = [
            [
                'label' => __('Verifying staff session & ICT permissions'),
                'detail' => __('Authenticating role-based access controls'),
            ],
            [
                'label' => __('Syncing telephone extensions & department queues'),
                'detail' => __('Fetching active SIP lines & routing groups'),
            ],
            [
                'label' => __('Loading staff directory & assignment records'),
                'detail' => __('Finalizing office assignments & quick links'),
            ],
        ];
        $roleBadge = auth()->user()?->roles?->isNotEmpty()
            ? \Illuminate\Support\Str::headline(auth()->user()->roles->first()->name)
            : auth()->user()?->job_title;
    @endphp

    @if ($loginToast)
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4500)" x-show="show"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-y-2 opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            role="status" aria-live="polite"
            class="fixed top-5 right-5 z-[60] flex max-w-sm items-start gap-3 rounded-xl border border-emerald-200 bg-white px-4 py-3 shadow-lg ring-1 ring-[#005f82]/10">
            <span
                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </span>

            <div class="min-w-0 flex-1 text-xs">
                <p class="font-extrabold text-[#005f82]">{{ $loginToast['title'] ?? __('Success') }}</p>
                <p class="mt-0.5 text-slate-600">{{ $loginToast['message'] ?? __('You are logged in.') }}</p>
            </div>

            <button type="button" @click="show = false"
                class="cursor-pointer rounded-md p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                aria-label="{{ __('Dismiss notification') }}">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <div
        x-data="bmaDashboardLoader(@js($dashboardSteps))"
        x-init="start()"
        x-on:livewire:navigating.window="clearTimers()"
        x-on:pagehide.window="clearTimers()"
        class="relative flex min-h-[calc(100vh-4rem)] w-full flex-1 items-center justify-center overflow-hidden bg-slate-50 p-4 sm:p-6">

        <!-- Subtle Nautical Grid & Ambient Glows -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div
                class="absolute inset-0 bg-[radial-gradient(#073B65_0.75px,transparent_0.75px)] opacity-[0.045] [background-size:20px_20px]">
            </div>
            <div class="absolute -left-28 -top-28 h-96 w-96 rounded-full bg-[#019ed5]/15 blur-3xl"></div>
            <div class="absolute -bottom-28 -right-28 h-96 w-96 rounded-full bg-[#073B65]/15 blur-3xl"></div>
            <div class="absolute left-1/2 top-1/2 h-[32rem] w-[32rem] -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#019ed5]/10 animate-[spin_40s_linear_infinite]"></div>
        </div>

        <!-- Main Card -->
        <div
            class="relative w-full max-w-xl overflow-hidden rounded-3xl border border-slate-200/90 bg-white/95 shadow-2xl shadow-slate-900/10 backdrop-blur">

            <!-- Top Tricolor Accent Bar -->
            <div class="h-1.5 w-full bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

            <!-- Institutional Header Banner -->
            <div
                class="relative overflow-hidden bg-gradient-to-r from-[#073B65] via-[#075985] to-[#019ed5] px-6 py-6 text-white sm:px-8">
                <div class="pointer-events-none absolute inset-0 opacity-15">
                    <div class="absolute -right-14 -top-14 h-44 w-44 rounded-full border-[22px] border-white"></div>
                    <div class="absolute -bottom-16 left-1/3 h-32 w-32 rounded-full border-[12px] border-[#F4C542]/60"></div>
                </div>

                <div class="relative flex items-center gap-4">
                    <div class="relative flex h-16 w-16 shrink-0 items-center justify-center">
                        <span
                            class="absolute inset-0 rounded-2xl border border-[#F4C542]/70 animate-[spin_10s_linear_infinite]"></span>
                        <span
                            class="absolute -inset-1 rounded-2xl border border-white/20 animate-[spin_16s_linear_infinite_reverse]"></span>
                        <div
                            class="relative flex h-14 w-14 items-center justify-center rounded-2xl border border-white/50 bg-gradient-to-br from-white via-white to-sky-50 p-2 shadow-lg shadow-[#04233d]/35 ring-2 ring-white/20">
                            <img src="{{ asset('images/BMA_Logo.png') }}" alt="Bandari Maritime Academy Logo"
                                class="h-full w-full object-contain" />
                        </div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#F4C542]">
                            Bandari Maritime Academy
                        </p>
                        <h1 class="mt-0.5 truncate text-lg font-extrabold tracking-tight text-white sm:text-xl">
                            IP Telephony &amp; Directory
                        </h1>
                        <p class="mt-0.5 text-xs text-sky-100/90">
                            Staff Administration Workspace
                        </p>
                    </div>

                    <div class="hidden shrink-0 items-center gap-1.5 rounded-full border border-white/25 bg-white/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-sky-50 backdrop-blur-sm sm:inline-flex">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>{{ __('Live') }}</span>
                    </div>
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-6 sm:p-8">
                <!-- Active Session & Role/Title Pill -->
                <div class="flex flex-wrap items-center justify-center gap-2">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-sky-200/90 bg-sky-50/90 px-3.5 py-1 text-xs font-bold text-[#075985]">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                        </span>
                        <span>{{ __('Signed in as') }} {{ auth()->user()?->name ?? __('ICT Administrator') }}</span>
                        @if ($roleBadge)
                            <span class="rounded-full bg-[#073B65] px-2 py-0.5 text-[10px] font-bold text-[#F4C542]">
                                {{ $roleBadge }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Triple-Ring Spinner + Preparing Heading -->
                <div class="mt-6 flex flex-col items-center text-center" role="status" aria-live="polite">
                    <div class="relative flex h-20 w-20 items-center justify-center">
                        <span class="absolute inset-0 rounded-full bg-[#019ed5]/10 animate-ping" style="animation-duration: 2.2s;"></span>
                        <div class="h-20 w-20 animate-[spin_2.4s_linear_infinite] rounded-full border-[3px] border-dashed border-[#073B65]/25 border-t-[#073B65]"></div>
                        <div class="absolute h-14 w-14 animate-[spin_1.3s_linear_infinite_reverse] rounded-full border-[3px] border-transparent border-r-[#019ed5] border-t-[#019ed5]"></div>
                        <div class="absolute h-9 w-9 animate-[spin_0.9s_linear_infinite] rounded-full border-[2.5px] border-transparent border-b-[#F4C542] border-l-[#F4C542]"></div>
                        <svg class="h-4 w-4 text-[#073B65]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                    </div>

                    <h2 class="mt-4 text-xl font-extrabold tracking-tight text-[#073B65] sm:text-2xl">
                        {{ __('Preparing Telephony Dashboard') }}
                    </h2>
                    <p class="mt-1.5 max-w-md text-xs font-medium leading-relaxed text-slate-600 sm:text-sm" x-text="steps[step]?.label ?? ''">
                        {{ $dashboardSteps[0]['label'] }}
                    </p>
                </div>

                <!-- Determinate Smooth Progress Bar -->
                <div class="mt-5">
                    <div class="mb-1.5 flex items-center justify-between text-[11px] font-semibold">
                        <span class="text-slate-500" x-text="autoRedirect ? labels.initializing : labels.paused"></span>
                        <span class="tabular-nums text-[#073B65]" x-text="progress + '%'">12%</span>
                    </div>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100 ring-1 ring-slate-200/60">
                        <div
                            class="h-full rounded-full bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542] transition-all duration-150 ease-out"
                            :style="'width: ' + progress + '%'">
                        </div>
                    </div>
                </div>

                <!-- Workspace Preparation Checklist -->
                <div class="mt-5 space-y-2.5 rounded-2xl border border-slate-200/80 bg-slate-50/80 p-4 text-left">
                    <template x-for="(item, idx) in steps" :key="idx">
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <template x-if="idx < step || isNavigating">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                    </span>
                                </template>
                                <template x-if="idx === step && !isNavigating">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                                        <span class="h-4 w-4 animate-spin rounded-full border-2 border-[#019ed5]/30 border-t-[#073B65]"></span>
                                    </span>
                                </template>
                                <template x-if="idx > step && !isNavigating">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                                        <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                    </span>
                                </template>

                                <div class="min-w-0">
                                    <p class="truncate"
                                        :class="idx <= step ? 'font-semibold text-slate-800' : 'text-slate-400'"
                                        x-text="item.label">
                                    </p>
                                    <p class="truncate text-[10px]"
                                        :class="idx === step ? 'text-slate-500' : 'text-slate-400/80'"
                                        x-text="item.detail">
                                    </p>
                                </div>
                            </div>

                            <span
                                class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold"
                                :class="(idx < step || isNavigating)
                                    ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                                    : (idx === step
                                        ? 'bg-sky-50 text-[#019ed5] ring-1 ring-sky-200'
                                        : 'bg-slate-100 text-slate-400')"
                                x-text="(idx < step || isNavigating) ? labels.ready : (idx === step ? labels.syncing : labels.queued)">
                            </span>
                        </div>
                    </template>
                </div>

                <!-- Primary CTA + Auto-Redirect Controls -->
                <div class="mt-6 space-y-3">
                    <a x-ref="dashboardLink" href="{{ route('admin.dashboard') }}" wire:navigate @click="clearTimers()"
                        class="group inline-flex w-full items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-[#073B65] to-[#0a4d82] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#073B65]/25 transition-all duration-150 hover:from-[#052e50] hover:to-[#073B65] focus:outline-none focus:ring-4 focus:ring-[#019ed5]/30">
                        <span class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-[#F4C542]"></span>
                        <span>{{ __('Proceed to Main Administrative Dashboard') }}</span>
                        <svg class="h-4 w-4 text-[#F4C542] transition-transform duration-150 group-hover:translate-x-0.5"
                            fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <div class="flex items-center justify-between px-1 text-xs text-slate-500">
                        <span x-show="autoRedirect && !isNavigating">
                            {{ __('Opening automatically in') }} <strong class="tabular-nums text-[#073B65]" x-text="seconds"></strong>s
                        </span>
                        <span x-show="!autoRedirect && !isNavigating" x-text="labels.pausedRedirect"></span>
                        <span x-show="isNavigating" class="inline-flex items-center gap-1.5 font-semibold text-[#073B65]">
                            <span class="h-3 w-3 animate-spin rounded-full border-2 border-[#019ed5]/30 border-t-[#073B65]"></span>
                            <span x-text="labels.redirecting"></span>
                        </span>

                        <button type="button" x-show="!isNavigating" @click="toggleAutoRedirect()"
                            class="font-semibold text-[#075985] underline-offset-2 hover:text-[#073B65] hover:underline">
                            <span x-text="autoRedirect ? labels.stay : labels.resume"></span>
                        </button>
                    </div>
                </div>

                <!-- Directory Quick Links -->
                <div class="mt-5 flex flex-wrap items-center justify-center gap-2 border-t border-slate-100 pt-4 text-xs">
                    @if (Route::has('admin.extensions'))
                        <a href="{{ route('admin.extensions') }}" wire:navigate @click="clearTimers()"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50/80 px-3 py-1.5 font-bold text-[#073B65] transition hover:border-[#019ed5] hover:bg-sky-50">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#019ed5]"></span>
                            {{ __('Extensions') }}
                        </a>
                    @endif
                    @if (Route::has('admin.departments'))
                        <a href="{{ route('admin.departments') }}" wire:navigate @click="clearTimers()"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50/80 px-3 py-1.5 font-bold text-[#073B65] transition hover:border-[#019ed5] hover:bg-sky-50">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#019ed5]"></span>
                            {{ __('Departments') }}
                        </a>
                    @endif
                    @if (Route::has('admin.staff'))
                        <a href="{{ route('admin.staff') }}" wire:navigate @click="clearTimers()"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50/80 px-3 py-1.5 font-bold text-[#073B65] transition hover:border-[#019ed5] hover:bg-sky-50">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#019ed5]"></span>
                            {{ __('Staff & Assignments') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bmaDashboardLoader', (steps) => ({
                autoRedirect: true,
                seconds: 4,
                progress: 12,
                step: 0,
                isNavigating: false,
                stepTimer: null,
                countdownTimer: null,
                progressTimer: null,
                steps,
                labels: {
                    initializing: @json(__('Initializing workspace')),
                    paused: @json(__('Paused')),
                    ready: @json(__('Ready')),
                    syncing: @json(__('Syncing')),
                    queued: @json(__('Queued')),
                    pausedRedirect: @json(__('Auto-redirect paused')),
                    redirecting: @json(__('Redirecting…')),
                    stay: @json(__('Stay on this screen')),
                    resume: @json(__('Resume auto-open')),
                },
                start() {
                    this.stepTimer = setInterval(() => {
                        if (this.autoRedirect && this.step < this.steps.length - 1) {
                            this.step++;
                        }
                    }, 1100);

                    this.progressTimer = setInterval(() => {
                        if (!this.autoRedirect || this.isNavigating) return;
                        if (this.progress < 96) {
                            this.progress = Math.min(96, this.progress + 2);
                        }
                    }, 85);

                    this.countdownTimer = setInterval(() => {
                        if (!this.autoRedirect || this.isNavigating) return;
                        if (this.seconds > 1) {
                            this.seconds--;
                        } else {
                            this.proceed();
                        }
                    }, 1000);
                },
                clearTimers() {
                    if (this.stepTimer) clearInterval(this.stepTimer);
                    if (this.countdownTimer) clearInterval(this.countdownTimer);
                    if (this.progressTimer) clearInterval(this.progressTimer);
                },
                proceed() {
                    if (this.isNavigating) return;
                    this.isNavigating = true;
                    this.step = this.steps.length - 1;
                    this.progress = 100;
                    this.clearTimers();
                    const link = this.$refs.dashboardLink;
                    if (link) link.click();
                },
                toggleAutoRedirect() {
                    this.autoRedirect = !this.autoRedirect;
                },
            }));
        });
    </script>
</x-layouts::app>