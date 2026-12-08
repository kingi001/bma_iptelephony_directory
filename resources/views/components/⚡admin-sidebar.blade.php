@php
$navGroups = [
[
'heading' => 'Overview',
'items' => [
[
'route' => 'admin.dashboard',
'label' => 'Dashboard',
'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0
011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
],
],
],
[
'heading' => 'Directory Management',
'items' => [
[
'route' => 'admin.extensions',
'label' => 'Extensions',
'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516
5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
],
[
'route' => 'admin.departments',
'label' => 'Departments',
'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0
011-1h2a1 1 0 011 1v5m-4 0h4',
],
[
'route' => 'admin.staff',
'label' => 'Staff & Assignments',
'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7
20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
],
],
],
];
@endphp

<div x-data="{ mobileOpen: false }">
    {{-- Mobile Top Bar --}}
    <div
        class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-[#073B65] px-4 py-2.5 text-white lg:hidden">
        <div class="flex items-center gap-2">
            <span class="h-2 w-2 rounded-full bg-[#F4C542]"></span>
            <span class="text-xs font-extrabold tracking-wide uppercase">BMA Admin Console</span>
        </div>

        <button type="button" @click="mobileOpen = !mobileOpen"
            class="inline-flex items-center gap-1.5 rounded-lg border border-white/20 bg-white/10 px-2.5 py-1.5 text-xs font-bold text-white hover:bg-white/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#F4C542]" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round"
                    d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>Menu</span>
        </button>
    </div>

    {{-- Mobile Backdrop --}}
    <div x-show="mobileOpen" x-cloak @click="mobileOpen = false"
        class="fixed inset-0 z-40 bg-[#04233d]/60 backdrop-blur-2xs lg:hidden"></div>

    {{-- Sidebar Rail --}}
    <aside :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-[#04233d] bg-[#073B65] text-white transition-transform duration-200 ease-in-out">

        {{-- Gold Top Accent --}}
        <div class="h-1 w-full bg-gradient-to-r from-[#019ed5] via-[#F4C542] to-[#019ed5]"></div>

        {{-- Brand Header --}}
        <div class="flex items-center justify-between border-b border-white/10 px-4 py-4">
            <div class="flex items-center gap-2.5">
                <div
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#F4C542] font-mono text-xs font-extrabold text-[#073B65] shadow-2xs">
                    BMA
                </div>
                <div class="min-w-0">
                    <div class="truncate text-xs font-extrabold tracking-wide text-white">
                        IP Telephony
                    </div>
                    <div class="truncate text-[10px] font-medium text-sky-200">
                        Admin Management
                    </div>
                </div>
            </div>

            <button type="button" @click="mobileOpen = false"
                class="rounded-md p-1 text-sky-200 hover:bg-white/10 hover:text-white lg:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Navigation Groups --}}
        <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
            @foreach($navGroups as $group)
            <div>
                <div class="mb-1.5 px-2.5 text-[10px] font-bold uppercase tracking-wider text-sky-200/70">
                    {{ $group['heading'] }}
                </div>

                <div class="space-y-1">
                    @foreach($group['items'] as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}" wire:navigate @click="mobileOpen = false" class="group flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-xs font-bold transition {{ $active
                                    ? 'bg-[#075985] text-white ring-1 ring-[#F4C542]/80 shadow-2xs'
                                    : 'text-sky-100/85 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 shrink-0 transition-colors {{ $active ? 'text-[#F4C542]' : 'text-[#019ed5] group-hover:text-[#F4C542]' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                        </svg>
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach

            {{-- Public Portal Shortcut --}}
            <div class="border-t border-white/10 pt-4">
                <div class="mb-1.5 px-2.5 text-[10px] font-bold uppercase tracking-wider text-sky-200/70">
                    Portal
                </div>
                <a href="{{ route('directory') }}" wire:navigate
                    class="group flex items-center justify-between rounded-lg border border-white/15 bg-[#04233d]/60 px-2.5 py-2 text-xs font-semibold text-sky-100 transition hover:border-[#F4C542]/60 hover:bg-[#04233d] hover:text-white">
                    <span class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#F4C542]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span>Public Directory</span>
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-3.5 w-3.5 text-sky-300 transition-transform group-hover:translate-x-0.5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </nav>

        {{-- Authenticated User Footer --}}
        @auth
        <div class="border-t border-white/10 bg-[#04233d]/55 p-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex min-w-0 items-center gap-2.5">
                    <span
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#019ed5]/25 font-mono text-xs font-extrabold text-[#F4C542]">
                        {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <div class="truncate text-xs font-bold text-white">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="truncate text-[10px] text-sky-200/75">
                            {{ auth()->user()->job_title ?? 'ICT Administrator' }}
                        </div>
                    </div>
                </div>

                @if(Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Sign out"
                        class="rounded-lg border border-white/15 p-1.5 text-sky-200 transition hover:border-rose-400/50 hover:bg-rose-500/20 hover:text-rose-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endauth
    </aside>
</div>