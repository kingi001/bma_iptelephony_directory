<?php

use App\Models\Department;
use App\Models\Extension;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component {
    public function with(): array
    {
        $totalExtensions = Extension::count();
        $totalDepartments = Department::count();
        $totalStaff = User::count();
        $sharedLinesCount = Extension::doesntHave('users')->count();
        $assignedExtensionsCount = Extension::has('users')->count();
        $departmentBreakdown = Department::query()
            ->withCount([
                'extensions',
                'extensions as shared_extensions_count' => fn ($q) => $q->doesntHave('users'),
            ])
            ->orderByDesc('extensions_count')
            ->orderBy('name')
            ->get();
        $recentExtensions = Extension::query()
            ->with(['department', 'users'])
            ->latest('updated_at')
            ->take(8)
            ->get();
        return [
            'metrics' => [
                'totalExtensions' => $totalExtensions,
                'totalDepartments' => $totalDepartments,
                'totalStaff' => $totalStaff,
                'sharedLinesCount' => $sharedLinesCount,
                'assignedExtensionsCount' => $assignedExtensionsCount,
            ],
            'departmentBreakdown' => $departmentBreakdown,
            'recentExtensions' => $recentExtensions,
        ];
    }
};
?>
<div>
    <div class="mx-auto max-w-6xl space-y-5 px-4 py-5 sm:px-8 lg:px-10">
        {{-- Executive Banner --}}
        <div class="relative z-20 rounded-xl border border-slate-200/90 bg-white shadow-2xs">
            {{-- Top Gradient Accent --}}
            <div class="h-1 w-full rounded-t-xl bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

            <div class="flex flex-col justify-between gap-4 px-5 py-4 xl:flex-row xl:items-center">
                {{-- Left: Logo + Title & Context --}}
                <div class="flex min-w-0 items-center gap-3.5">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-slate-200/90 bg-slate-50/80 p-1.5 shadow-2xs sm:h-13 sm:w-13">
                        <img src="{{ asset('images/BMA_Logo.png') }}" alt="Bandari Maritime Academy Logo"
                            class="h-full w-full object-contain" />
                    </div>

                    <div class="min-w-0">
                        <div
                            class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#075985]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                            Bandari Maritime Academy · VoIP Operations
                        </div>
                        <h1 class="mt-0.5 text-lg font-extrabold tracking-tight text-[#073B65] sm:text-xl">
                            Telephony Directory Dashboard
                        </h1>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Overview of institutional extensions, department coverage, and assigned personnel.
                        </p>
                    </div>
                </div>

                {{-- Right: Single-Row Action Bar (Settings immediately after Public Portal) --}}
                <div class="flex shrink-0 flex-wrap items-center gap-2 sm:flex-nowrap">
                    <a href="{{ route('admin.extensions') }}" wire:navigate
                        class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg bg-[#073B65] px-3 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#075985] focus:outline-none focus:ring-2 focus:ring-[#073B65]/40">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#F4C542]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 5h6m-6 4h4" />
                        </svg>
                        <span>Manage Extensions</span>
                    </a>

                    <a href="{{ route('admin.departments') }}" wire:navigate
                        class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg border px-3 py-2 text-xs font-bold shadow-2xs transition focus:outline-none focus:ring-2 focus:ring-[#019ed5]/40 {{ request()->routeIs('admin.departments*') ? 'border-[#073B65] bg-sky-50 text-[#073B65]' : 'border-slate-200 bg-white text-[#073B65] hover:border-[#073B65] hover:bg-sky-50/70' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#019ed5]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Departments</span>
                    </a>

                    <a href="{{ route('admin.staff') }}" wire:navigate
                        class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg border px-3 py-2 text-xs font-bold shadow-2xs transition focus:outline-none focus:ring-2 focus:ring-[#019ed5]/40 {{ request()->routeIs('admin.staff*') ? 'border-[#073B65] bg-sky-50 text-[#073B65]' : 'border-slate-200 bg-white text-[#073B65] hover:border-[#073B65] hover:bg-sky-50/70' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#019ed5]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Staff</span>
                    </a>

                    <a href="{{ url('/') }}" wire:navigate
                        class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg border border-sky-200 bg-sky-50/80 px-3 py-2 text-xs font-bold text-[#075985] transition hover:border-[#019ed5] hover:bg-sky-100 focus:outline-none focus:ring-2 focus:ring-[#019ed5]/40">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#019ed5]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span>Public Portal</span>
                    </a>

                    {{-- Settings Dropdown (Immediately after Public Portal on the same row) --}}
                    <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false"
                        @keydown.escape.window="open = false">
                        <button type="button" @click="open = !open" :aria-expanded="open" aria-haspopup="true"
                            class="inline-flex cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-[#073B65] shadow-2xs transition-all duration-150 hover:border-[#019ed5] hover:bg-sky-50/60 focus:outline-none focus:ring-2 focus:ring-[#019ed5]/40"
                            :class="{ 'border-[#019ed5] bg-sky-50/70 ring-2 ring-[#019ed5]/20': open }">
                            <svg class="h-3.5 w-3.5 text-[#019ed5] transition-transform duration-300"
                                :class="{ 'rotate-45': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Settings</span>
                            <svg class="h-3.5 w-3.5 text-slate-400 transition-transform duration-150"
                                :class="{ 'rotate-180 text-[#019ed5]': open }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        {{-- Dropdown Panel --}}
                        <div x-show="open" x-cloak role="menu" x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                            class="absolute right-0 z-50 mt-2 w-64 origin-top-right overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-xl ring-1 ring-black/5">

                            {{-- Top Accent Bar --}}
                            <div class="h-1 w-full bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

                            {{-- Authenticated User Summary --}}
                            @auth
                            <div class="border-b border-slate-100 bg-slate-50/70 px-3.5 py-2.5">
                                <p class="truncate text-xs font-extrabold text-[#073B65]">
                                    {{ auth()->user()->name }}
                                </p>
                                <p class="truncate text-[11px] text-slate-500">
                                    {{ auth()->user()->email }}
                                </p>
                            </div>
                            @endauth

                            {{-- Personal Account Section --}}
                            <div class="p-1.5">
                                <div
                                    class="px-2.5 pb-1 pt-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                    Account
                                </div>

                                <a href="/settings/profile" wire:navigate role="menuitem"
                                    class="group flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold transition-all duration-150 focus:bg-sky-50 focus:text-[#073B65] focus:outline-none {{ request()->is('settings/profile*') ? 'bg-sky-50/90 text-[#073B65]' : 'text-slate-700 hover:bg-sky-50 hover:text-[#073B65]' }}">
                                    <span class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg transition-colors duration-150 {{ request()->is('settings/profile*') ? 'bg-[#019ed5] text-white' : 'bg-sky-50 text-[#019ed5] group-hover:bg-[#019ed5] group-hover:text-white' }}">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </span>
                                        <span>Profile</span>
                                    </span>
                                    <svg class="h-3.5 w-3.5 transition-all duration-150 {{ request()->is('settings/profile*') ? 'translate-x-0.5 text-[#019ed5] opacity-100' : 'text-slate-400 opacity-0 group-hover:translate-x-0.5 group-hover:text-[#019ed5] group-hover:opacity-100' }}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>

                                <a href="/settings/security" wire:navigate role="menuitem"
                                    class="group mt-0.5 flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold transition-all duration-150 focus:bg-sky-50 focus:text-[#073B65] focus:outline-none {{ request()->is('settings/security*') ? 'bg-amber-50/90 text-[#073B65]' : 'text-slate-700 hover:bg-sky-50 hover:text-[#073B65]' }}">
                                    <span class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg transition-colors duration-150 {{ request()->is('settings/security*') ? 'bg-[#F4C542] text-[#073B65]' : 'bg-amber-50 text-amber-600 group-hover:bg-[#F4C542] group-hover:text-[#073B65]' }}">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                            </svg>
                                        </span>
                                        <span>Security</span>
                                    </span>
                                    <svg class="h-3.5 w-3.5 transition-all duration-150 {{ request()->is('settings/security*') ? 'translate-x-0.5 text-[#019ed5] opacity-100' : 'text-slate-400 opacity-0 group-hover:translate-x-0.5 group-hover:text-[#019ed5] group-hover:opacity-100' }}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>

                            <div class="border-t border-slate-100"></div>

                            {{-- Administration Section --}}
                            <div class="p-1.5">
                                <div
                                    class="px-2.5 pb-1 pt-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                    Administration
                                </div>

                                <a href="/admin/users" wire:navigate role="menuitem"
                                    class="group flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold transition-all duration-150 focus:bg-sky-50 focus:text-[#073B65] focus:outline-none {{ request()->is('admin/users*') ? 'bg-sky-50/90 text-[#073B65]' : 'text-slate-700 hover:bg-sky-50 hover:text-[#073B65]' }}">
                                    <span class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg transition-colors duration-150 {{ request()->is('admin/users*') ? 'bg-[#073B65] text-white' : 'bg-slate-100 text-[#073B65] group-hover:bg-[#073B65] group-hover:text-white' }}">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </span>
                                        <span>Account Management</span>
                                    </span>
                                    <svg class="h-3.5 w-3.5 transition-all duration-150 {{ request()->is('admin/users*') ? 'translate-x-0.5 text-[#019ed5] opacity-100' : 'text-slate-400 opacity-0 group-hover:translate-x-0.5 group-hover:text-[#019ed5] group-hover:opacity-100' }}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>

                                <a href="/admin/departments" wire:navigate role="menuitem"
                                    class="group mt-0.5 flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold transition-all duration-150 focus:bg-sky-50 focus:text-[#073B65] focus:outline-none {{ request()->is('admin/departments*') ? 'bg-sky-50/90 text-[#073B65]' : 'text-slate-700 hover:bg-sky-50 hover:text-[#073B65]' }}">
                                    <span class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg transition-colors duration-150 {{ request()->is('admin/departments*') ? 'bg-[#075985] text-white' : 'bg-sky-50 text-[#075985] group-hover:bg-[#075985] group-hover:text-white' }}">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        </span>
                                        <span>Department Setup</span>
                                    </span>
                                    <svg class="h-3.5 w-3.5 transition-all duration-150 {{ request()->is('admin/departments*') ? 'translate-x-0.5 text-[#019ed5] opacity-100' : 'text-slate-400 opacity-0 group-hover:translate-x-0.5 group-hover:text-[#019ed5] group-hover:opacity-100' }}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>

                                <a href="/admin/roles" wire:navigate role="menuitem"
                                    class="group mt-0.5 flex items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold transition-all duration-150 focus:bg-sky-50 focus:text-[#073B65] focus:outline-none {{ request()->is('admin/roles*') ? 'bg-sky-50/90 text-[#073B65]' : 'text-slate-700 hover:bg-sky-50 hover:text-[#073B65]' }}">
                                    <span class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg transition-colors duration-150 {{ request()->is('admin/roles*') ? 'bg-[#019ed5] text-white' : 'bg-sky-50 text-[#019ed5] group-hover:bg-[#019ed5] group-hover:text-white' }}">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                            </svg>
                                        </span>
                                        <span>Roles &amp; Permissions</span>
                                    </span>
                                    <svg class="h-3.5 w-3.5 transition-all duration-150 {{ request()->is('admin/roles*') ? 'translate-x-0.5 text-[#019ed5] opacity-100' : 'text-slate-400 opacity-0 group-hover:translate-x-0.5 group-hover:text-[#019ed5] group-hover:opacity-100' }}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>

                            {{-- Logout Footer --}}
                            @if (Route::has('logout'))
                            <div class="border-t border-slate-100 bg-slate-50/70 p-1.5">
                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <button type="submit" role="menuitem"
                                        class="group flex w-full cursor-pointer items-center justify-between rounded-lg px-2.5 py-2 text-xs font-bold text-rose-600 transition-all duration-150 hover:bg-rose-50 hover:text-rose-700 focus:bg-rose-50 focus:outline-none">
                                        <span class="flex items-center gap-2.5">
                                            <span
                                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-rose-100/80 text-rose-600 transition-colors duration-150 group-hover:bg-rose-600 group-hover:text-white">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                </svg>
                                            </span>
                                            <span>Logout</span>
                                        </span>
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Total Extensions --}}
            <a href="{{ route('admin.extensions') }}" wire:navigate
                class="group relative overflow-hidden rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-[#073B65]/40 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#019ed5]/40">
                <span
                    class="absolute inset-x-0 top-0 h-0.5 bg-[#073B65] transition-all duration-200 group-hover:h-1"></span>

                <div class="flex items-center justify-between gap-2">
                    <span
                        class="text-[11px] font-bold uppercase tracking-wider text-slate-500 transition-colors group-hover:text-[#073B65]">
                        Total Extensions
                    </span>
                    <span
                        class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#073B65]/10 text-[#073B65] transition-colors duration-200 group-hover:bg-[#073B65] group-hover:text-[#F4C542]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-2.5 flex items-baseline justify-between">
                    <span class="font-mono text-2xl font-extrabold tabular-nums tracking-tight text-[#073B65]">
                        {{ $metrics['totalExtensions'] }}
                    </span>
                    <span class="rounded bg-[#073B65]/10 px-1.5 py-0.5 font-mono text-[10px] font-bold text-[#073B65]">
                        VOIP
                    </span>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-500">
                    <span class="font-semibold text-slate-700">{{ $metrics['assignedExtensionsCount'] }}</span> assigned
                    ·
                    <span class="font-semibold text-slate-700">{{ $metrics['sharedLinesCount'] }}</span>
                    shared/unassigned
                </p>
            </a>
            {{-- Departments --}}
            <a href="{{ route('admin.departments') }}" wire:navigate
                class="group relative overflow-hidden rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-[#019ed5]/50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#019ed5]/40">
                <span
                    class="absolute inset-x-0 top-0 h-0.5 bg-[#019ed5] transition-all duration-200 group-hover:h-1"></span>
                <div class="flex items-center justify-between gap-2">
                    <span
                        class="text-[11px] font-bold uppercase tracking-wider text-slate-500 transition-colors group-hover:text-[#075985]">
                        Departments
                    </span>
                    <span
                        class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#019ed5]/15 text-[#075985] transition-colors duration-200 group-hover:bg-[#019ed5] group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </span>
                </div>
                <div class="mt-2.5 flex items-baseline justify-between">
                    <span class="font-mono text-2xl font-extrabold tabular-nums tracking-tight text-[#073B65]">
                        {{ $metrics['totalDepartments'] }}
                    </span>
                    <span class="rounded bg-[#019ed5]/15 px-1.5 py-0.5 font-mono text-[10px] font-bold text-[#075985]">
                        UNITS
                    </span>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-500">
                    Academic and administrative divisions
                </p>
            </a>
            {{-- Directory Staff --}}
            <a href="{{ route('admin.staff') }}" wire:navigate
                class="group relative overflow-hidden rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-emerald-500/40 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                <span
                    class="absolute inset-x-0 top-0 h-0.5 bg-emerald-600 transition-all duration-200 group-hover:h-1"></span>

                <div class="flex items-center justify-between gap-2">
                    <span
                        class="text-[11px] font-bold uppercase tracking-wider text-slate-500 transition-colors group-hover:text-emerald-800">
                        Directory Staff
                    </span>
                    <span
                        class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition-colors duration-200 group-hover:bg-emerald-600 group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-2.5 flex items-baseline justify-between">
                    <span class="font-mono text-2xl font-extrabold tabular-nums tracking-tight text-[#073B65]">
                        {{ $metrics['totalStaff'] }}
                    </span>
                    <span class="rounded bg-emerald-50 px-1.5 py-0.5 font-mono text-[10px] font-bold text-emerald-700">
                        USERS
                    </span>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-500">
                    Officers with directory profiles
                </p>
            </a>
            {{-- Shared / Unassigned Lines --}}
            <a href="{{ route('admin.extensions') }}" wire:navigate
                class="group relative overflow-hidden rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-[#F4C542] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#F4C542]/50">
                <span
                    class="absolute inset-x-0 top-0 h-0.5 bg-[#F4C542] transition-all duration-200 group-hover:h-1"></span>

                <div class="flex items-center justify-between gap-2">
                    <span
                        class="text-[11px] font-bold uppercase tracking-wider text-slate-500 transition-colors group-hover:text-[#073B65]">
                        Shared / Unassigned
                    </span>
                    <span
                        class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#F4C542]/25 text-[#073B65] transition-colors duration-200 group-hover:bg-[#F4C542]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                        </svg>
                    </span>
                </div>

                <div class="mt-2.5 flex items-baseline justify-between">
                    <span class="font-mono text-2xl font-extrabold tabular-nums tracking-tight text-[#073B65]">
                        {{ $metrics['sharedLinesCount'] }}
                    </span>
                    <span class="rounded bg-[#F4C542]/25 px-1.5 py-0.5 font-mono text-[10px] font-bold text-[#073B65]">
                        LINES
                    </span>
                </div>

                <p class="mt-1.5 text-[11px] text-slate-500">
                    Lines without individual staff attached
                </p>
            </a>
        </div>

        {{-- Main Grid: Department Coverage + Recently Updated Extensions --}}
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            {{-- Department Coverage --}}
            <div class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs lg:col-span-5">
                <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50/90 px-4 py-3">
                    <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#073B65]">
                        Department Extension Coverage
                    </h2>
                    <a href="{{ route('admin.departments') }}" wire:navigate
                        class="text-[11px] font-bold text-[#019ed5] hover:underline">
                        View All
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($departmentBreakdown as $dept)
                    <div class="flex items-center justify-between gap-3 px-4 py-2.5 text-xs">
                        <div class="min-w-0">
                            <div class="truncate font-bold text-slate-900">
                                {{ $dept->name }}
                            </div>
                            <div class="flex items-center gap-2 text-[11px] text-slate-500">
                                @if($dept->code)
                                <span class="font-mono font-semibold text-[#075985]">{{ $dept->code }}</span>
                                @endif
                                @if($dept->block)
                                <span>· {{ $dept->block }}</span>
                                @endif
                                @if($dept->shared_extensions_count > 0)
                                <span
                                    class="rounded bg-[#F4C542]/25 px-1.5 py-0.2 text-[10px] font-bold text-[#073B65]">
                                    {{ $dept->shared_extensions_count }} shared
                                </span>
                                @endif
                            </div>
                        </div>

                        <span
                            class="shrink-0 rounded-md bg-[#073B65] px-2.5 py-1 font-mono text-xs font-extrabold tabular-nums text-white">
                            {{ $dept->extensions_count }}
                        </span>
                    </div>
                    @empty
                    <div class="px-4 py-8 text-center text-xs text-slate-500">
                        No departments configured yet.
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Recently Updated Extensions --}}
            <div class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs lg:col-span-7">
                <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50/90 px-4 py-3">
                    <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#073B65]">
                        Recently Updated Extensions
                    </h2>
                    <a href="{{ route('admin.extensions') }}" wire:navigate
                        class="text-[11px] font-bold text-[#019ed5] hover:underline">
                        Manage All
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr
                                class="border-b border-slate-100 bg-white text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-2 px-4">Extension</th>
                                <th class="py-2 px-4">Department</th>
                                <th class="py-2 px-4">Assigned To</th>
                                <th class="py-2 px-4 text-right">Updated</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($recentExtensions as $ext)
                            <tr class="transition hover:bg-sky-50/40">
                                <td class="py-2.5 px-4 font-mono text-sm font-extrabold tabular-nums text-[#073B65]">
                                    {{ $ext->extension_number }}
                                </td>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">
                                    {{ $ext->department?->code ?: ($ext->department?->name ?? '—') }}
                                </td>
                                <td class="py-2.5 px-4 text-slate-700">
                                    @if($ext->users->isNotEmpty())
                                    {{ $ext->users->pluck('name')->join(', ') }}
                                    @else
                                    <span class="text-slate-400">{{ $ext->line_label ?: 'Shared Line' }}</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-4 text-right text-[11px] text-slate-500 whitespace-nowrap">
                                    {{ $ext->updated_at?->diffForHumans() ?? '—' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-8 px-4 text-center text-xs text-slate-500">
                                    No extensions found in the directory.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>