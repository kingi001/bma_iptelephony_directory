<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-dvh bg-slate-50 text-slate-900 antialiased selection:bg-[#019ed5]/20 selection:text-[#073B65] dark:bg-neutral-950 dark:text-neutral-100">
        <div class="relative grid min-h-dvh flex-col items-center justify-center lg:max-w-none lg:grid-cols-12">
            {{-- Left Brand & Operational Showcase Panel (Desktop) --}}
            <div class="relative hidden h-full flex-col justify-between overflow-hidden bg-[#073B65] p-10 text-white lg:col-span-5 lg:flex xl:col-span-6 xl:p-14">
                {{-- Layered Maritime Gradient & Subtle Grid Backdrop --}}
                <div class="absolute inset-0 bg-gradient-to-br from-[#04233d] via-[#073B65] to-[#075985]"></div>
                <div
                    class="absolute inset-0 opacity-[0.08]"
                    style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;"
                ></div>
                {{-- Ambient Glow Accents --}}
                <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#019ed5]/25 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-[#F4C542]/15 blur-3xl"></div>
                {{-- Top Accent Strip --}}
                <div class="absolute inset-x-0 top-0 z-20 h-1 bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

                {{-- Top Brand Header --}}
                <div class="relative z-20 flex items-center justify-between gap-4">
                    <a
                        href="{{ route('directory.index') }}"
                        wire:navigate
                        class="group inline-flex items-center gap-3 text-base font-extrabold tracking-tight text-white transition hover:opacity-95"
                    >
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/15 bg-white/10 shadow-sm backdrop-blur-xs transition group-hover:border-[#F4C542]/50 group-hover:bg-white/15">
                            <x-app-logo-icon class="h-6 w-6 fill-current text-white" />
                        </span>
                        <span class="flex flex-col">
                            <span class="leading-tight">{{ config('app.name', 'BMA IP Telephony') }}</span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-sky-200/80">
                                Bandari Maritime Academy
                            </span>
                        </span>
                    </a>

                    <a
                        href="{{ route('directory.index') }}"
                        wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-bold text-sky-100 backdrop-blur-xs transition hover:border-[#F4C542]/50 hover:bg-white/15 hover:text-white"
                    >
                        <flux:icon.arrow-left class="size-3.5 text-[#F4C542]" />
                        <span>{{ __('Public Directory') }}</span>
                    </a>
                </div>

                {{-- Center Feature Highlights --}}
                <div class="relative z-20 my-auto max-w-lg space-y-6 py-10">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-sky-100 backdrop-blur-xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                        {{ __('Unified VoIP & Extension Operations') }}
                    </div>

                    <h2 class="text-2xl font-extrabold leading-snug tracking-tight text-white xl:text-3xl">
                        {{ __('Institutional Communications & Extension Management') }}
                    </h2>

                    <p class="text-sm leading-relaxed text-sky-100/85">
                        {{ __('Centralized administration for campus extensions, departmental routing, and authorized staff directory records.') }}
                    </p>

                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-xs">
                            <div class="flex items-center gap-2 text-xs font-bold text-[#F4C542]">
                                <flux:icon.phone class="size-4" />
                                <span>{{ __('Direct Routing') }}</span>
                            </div>
                            <p class="mt-1 text-xs text-sky-100/75">
                                {{ __('Real-time extension lookup across all academic and administrative units.') }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-xs">
                            <div class="flex items-center gap-2 text-xs font-bold text-[#019ed5]">
                                <flux:icon.shield-check class="size-4" />
                                <span>{{ __('Role-Based Access') }}</span>
                            </div>
                            <p class="mt-1 text-xs text-sky-100/75">
                                {{ __('Protected by passkeys, 2FA verification, and audited permissions.') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Bottom Quote Card --}}
                @php
                    [$message, $author] = str(Illuminate\Foundation\Inspiring::quotes()->random())->explode('-');
                @endphp

                <div class="relative z-20 rounded-xl border border-white/10 bg-black/20 p-5 backdrop-blur-xs">
                    <blockquote class="space-y-2">
                        <p class="text-sm font-medium italic leading-relaxed text-white/95">
                            &ldquo;{{ trim($message) }}&rdquo;
                        </p>
                        <footer class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#F4C542]">
                            <span class="h-px w-4 bg-[#F4C542]/70"></span>
                            <span>{{ trim($author) }}</span>
                        </footer>
                    </blockquote>
                </div>
            </div>

            {{-- Right Authentication Form Column --}}
            <div class="relative flex min-h-dvh w-full flex-col justify-between px-6 py-8 sm:px-10 lg:col-span-7 lg:p-10 xl:col-span-6">
                {{-- Mobile Top Bar --}}
                <div class="flex items-center justify-between lg:hidden">
                    <a
                        href="{{ route('directory.index') }}"
                        wire:navigate
                        class="inline-flex items-center gap-2.5 text-sm font-extrabold text-[#073B65] dark:text-white"
                    >
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#073B65] text-white shadow-2xs">
                            <x-app-logo-icon class="size-5 fill-current" />
                        </span>
                        <span>{{ config('app.name', 'BMA IP Telephony') }}</span>
                    </a>

                    <a
                        href="{{ route('directory.index') }}"
                        wire:navigate
                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-[#073B65] shadow-2xs transition hover:border-[#019ed5] dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-200"
                    >
                        <flux:icon.arrow-left class="size-3.5 text-[#019ed5]" />
                        <span>{{ __('Directory') }}</span>
                    </a>
                </div>

                {{-- Centered Auth Card Container --}}
                <div class="mx-auto my-auto w-full max-w-[400px] py-6">
                    <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-8 dark:border-neutral-800 dark:bg-neutral-900">
                        {{ $slot }}
                    </div>
                </div>

                {{-- Subtle Institutional Footer --}}
                <div class="text-center text-[11px] font-medium text-slate-400 dark:text-neutral-500">
                    &copy; {{ date('Y') }} {{ __('Bandari Maritime Academy · ICT Division') }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>