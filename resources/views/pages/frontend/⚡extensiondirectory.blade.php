<?php

use App\Models\Department;
use App\Models\Extension;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
new
#[Layout('layouts::app')]
#[Title('BMA IP Telephony Directory')]
class extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'dept', except: '')]
    public string $selectedDepartment = '';

    public function selectDepartment(string $departmentId): void
    {
        $this->selectedDepartment = $this->selectedDepartment === $departmentId ? '' : $departmentId;
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->selectedDepartment = '';
    }

    public function with(): array
    {
        $term = trim($this->search);

        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'block']);

        $extensions = Extension::query()
            ->with([
                'department:id,name,code,block',
                'users' => fn ($query) => $query
                    ->where('users.is_active', true)
                    ->orderByPivot('is_primary', 'desc')
                    ->orderBy('users.name'),
            ])
            ->where('is_active', true)
            ->whereHas('department', fn ($q) => $q->where('is_active', true))
            ->when($this->selectedDepartment !== '', function ($query) {
                $query->where('department_id', $this->selectedDepartment);
            })
            ->when($term !== '', function ($query) use ($term) {
                $like = '%' . $term . '%';

                $query->where(function ($sub) use ($like) {
                    $sub->where('extension_number', 'like', $like)
                        ->orWhere('line_label', 'like', $like)
                        ->orWhere('location', 'like', $like)
                        ->orWhereHas('department', function ($dept) use ($like) {
                            $dept->where('name', 'like', $like)
                                ->orWhere('code', 'like', $like);
                        })
                        ->orWhereHas('users', function ($user) use ($like) {
                            $user->where('name', 'like', $like)
                                ->orWhere('job_title', 'like', $like);
                        });
                });
            })
            ->orderBy('extension_number')
            ->get();

        $groupedDepartments = $extensions
            ->groupBy('department_id')
            ->sortBy(fn ($group) => $group->first()->department->name ?? '');

        return [
            'departments' => $departments,
            'groupedDepartments' => $groupedDepartments,
            'totalMatches' => $extensions->count(),
        ];
    }
};
?>
<div class="min-h-screen space-y-5 bg-slate-50/70">
    {{-- Sticky Top Header --}}
    <header
        class="sticky top-0 z-50 w-full overflow-hidden border-b border-white/15 bg-gradient-to-r from-[#005f82] via-[#009ED8] to-[#0077a3] shadow-md">
        <div class="pointer-events-none absolute inset-0 opacity-15" aria-hidden="true">
            <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full border-[30px] border-white"></div>
            <div class="absolute -right-5 -bottom-32 h-72 w-72 rounded-full border-[20px] border-white"></div>
        </div>

        <div
            class="relative mx-auto flex max-w-6xl flex-col gap-3 px-4 py-2.5 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-10">
            {{-- Brand --}}
            <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                <div
                    class="group relative flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/40 bg-gradient-to-br from-white via-white to-sky-50 p-1 shadow-md shadow-[#005a7d]/30 ring-2 ring-white/15 transition-all duration-300 hover:scale-105 hover:ring-white/25 sm:h-14 sm:w-14 md:h-16 md:w-16 md:p-1.5">
                    <img src="{{ asset('images/BMA_Logo.png') }}" alt="{{ __('Bandari Maritime Academy Logo') }}"
                        class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-105"
                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');" />
                    <div class="hidden text-center leading-none">
                        <span class="block text-[10px] font-extrabold text-[#073B65]">BMA</span>
                        <span class="block text-[7px] font-bold uppercase text-amber-600">MSA</span>
                    </div>
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1
                            class="text-base font-extrabold leading-tight tracking-wide text-white sm:text-xl md:text-2xl">
                            {{ __('IP Telephony Directory') }}
                        </h1>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#F4C542]/40 bg-[#004b66]/65 px-2.5 py-0.5 text-[10px] font-bold text-[#F4C542]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]" aria-hidden="true"></span>
                            {{ __('VoIP') }}
                        </span>
                    </div>

                    <div class="mt-0.5 flex items-center gap-2 sm:mt-1">
                        <div class="h-[2px] w-6 shrink-0 rounded-full bg-[#F4C542] sm:w-8" aria-hidden="true"></div>
                        <p
                            class="truncate text-[10px] font-semibold uppercase tracking-[0.14em] text-white/95 sm:text-xs sm:tracking-[0.18em]">
                            {{ __('Bandari Maritime Academy') }}
                        </p>
                    </div>

                    <p class="mt-1 text-[11px] leading-snug text-white/90 sm:text-xs">
                        {{ __('Internal extension lookup across academic and administrative departments.') }}
                    </p>
                </div>
            </div>
            {{-- Actions --}}
            <div class="flex w-full flex-wrap items-center gap-2 md:w-auto md:shrink-0 md:flex-nowrap md:gap-2.5">
                <div
                    class="flex w-full items-center gap-2.5 rounded-xl border border-white/25 bg-[#004b66]/55 px-3 py-1.5 backdrop-blur-xs sm:w-auto sm:px-3.5 sm:py-2">
                    <div
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15 ring-1 ring-white/25 sm:h-9 sm:w-9">
                        <span class="relative flex h-2.5 w-2.5" aria-hidden="true">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                        </span>
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-bold leading-tight text-white">{{ __('VoIP Active') }}</p>
                        <p class="mt-0.5 truncate text-[11px] leading-tight text-sky-100">{{ __('Campus extensions') }}
                        </p>
                    </div>
                </div>

                <a href="{{ auth()->check() ? route('admin.dashboard') : (Route::has('login') ? route('login') : '#') }}"
                    wire:navigate
                    class="group inline-flex flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-[#F4C542] bg-[#005f82] px-3.5 py-2 text-xs font-bold text-white transition hover:bg-[#F4C542] hover:text-[#004b66] focus:outline-none focus:ring-2 focus:ring-[#F4C542]/60 md:flex-none">
                    @if (auth()->check())
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#F4C542] transition-colors group-hover:text-[#004b66]"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="truncate">{{ __('Admin Dashboard') }}</span>
                    @else
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#F4C542] transition-colors group-hover:text-[#004b66]"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    <span class="truncate">{{ __('Staff Login') }}</span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    {{-- Hero Banner: Collapses automatically when searching or filtering --}}
    @if ($search === '' && $selectedDepartment === '')
    <section
        class="relative w-full overflow-hidden border-b border-slate-200/80 bg-gradient-to-b from-white via-sky-50/40 to-white px-4 pt-3.5 pb-5 text-[#073B65] shadow-2xs sm:px-6 sm:pt-4 sm:pb-6">
        <div class="pointer-events-none absolute -right-12 -top-12 h-36 w-36 rounded-full bg-[#019ed5]/10 blur-2xl"
            aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-12 -left-12 h-36 w-36 rounded-full bg-[#073B65]/5 blur-2xl"
            aria-hidden="true"></div>

        <div class="relative mx-auto flex max-w-3xl flex-col items-center text-center">
            <span
                class="mb-1.5 inline-flex items-center gap-1.5 rounded-full border border-[#073B65]/15 bg-white px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#075985] shadow-2xs">
                <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]" aria-hidden="true"></span>
                {{ __('Internal Communications') }}
            </span>

            {{-- <h2 class="text-xl font-extrabold leading-tight tracking-tight text-[#073B65] sm:text-2xl md:text-[26px]">
                {{ __('BMA IP Telephony') }} <span class="text-[#019ed5]">{{ __('Extension Directory') }}</span>
            </h2> --}}
            <!-- Main Title -->
            <h2 class="mt-2 text-lg font-extrabold leading-tight tracking-tight text-[#073B65] sm:text-2xl">
                BMA IP Telephony
                <span class="bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#0284c7] bg-clip-text text-transparent">
                    Extension Directory
                </span>
            </h2>

            <p class="mt-1.5 max-w-xl text-xs font-medium leading-relaxed text-slate-600 sm:text-sm">
                {{ __('Search department lines, assigned officers, and direct extensions across Bandari Maritime
                Academy.') }}
            </p>

            <div class="mt-3.5 flex flex-wrap items-center justify-center gap-2">
                <div
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/90 bg-white px-3 py-1 text-xs font-semibold text-[#073B65] shadow-2xs">
                    <svg class="h-3.5 w-3.5 text-[#019ed5]" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>{{ __('Instant Search') }}</span>
                </div>

                <div
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/90 bg-white px-3 py-1 text-xs font-semibold text-[#073B65] shadow-2xs">
                    <svg class="h-3.5 w-3.5 text-[#019ed5]" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path
                            d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4zM3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" />
                    </svg>
                    <span>{{ __('Department View') }}</span>
                </div>

                <div
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/90 bg-white px-3 py-1 text-xs font-semibold text-[#073B65] shadow-2xs">
                    <svg class="h-3.5 w-3.5 text-[#019ed5]" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path
                            d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                    </svg>
                    <span>{{ __('One-Click Copy') }}</span>
                </div>
            </div>
        </div>
    </section>
    @endif

    <div class="mx-auto max-w-6xl space-y-5 px-4 pt-1 pb-10 sm:px-8 lg:px-10">
        {{-- Search & Department Filter Panel --}}
        <div
            class="relative overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-4 shadow-sm ring-1 ring-slate-900/[0.02] sm:p-5">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

            <div class="space-y-3.5">
                <div class="flex flex-col gap-2.5 sm:flex-row">
                    <div class="relative flex-1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#075985]"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                            </svg>
                        </div>

                        <input type="text" wire:model.live.debounce.250ms="search"
                            aria-label="{{ __('Search directory') }}"
                            placeholder="{{ __('Search by department (e.g. ICT, Finance), staff name, or extension number...') }}"
                            autofocus
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/70 py-2.5 pl-10 pr-16 text-xs font-medium text-slate-800 placeholder:text-slate-400 transition focus:border-[#019ed5] focus:bg-white focus:ring-4 focus:ring-[#019ed5]/15 focus:outline-none sm:text-sm">

                        @if ($search !== '')
                        <button type="button" wire:click="$set('search', '')"
                            class="absolute right-2 top-1/2 -translate-y-1/2 cursor-pointer rounded-md bg-slate-200 px-2 py-1 text-[11px] font-bold text-slate-700 transition hover:bg-[#073B65] hover:text-white">
                            {{ __('Clear') }}
                        </button>
                        @endif
                    </div>

                    @if ($search !== '' || $selectedDepartment !== '')
                    <button type="button" wire:click="clearFilters"
                        class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-[#F4C542] bg-[#F4C542]/20 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-[#073B65] transition hover:bg-[#F4C542]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>{{ __('Reset') }}</span>
                    </button>
                    @endif
                </div>

                {{-- Department Filter Chips --}}
                <div class="flex flex-wrap items-center gap-1.5 border-t border-slate-100 pt-3" role="group"
                    aria-label="{{ __('Filter by department') }}">
                    <span
                        class="mr-1 inline-flex items-center gap-1 text-[10px] font-extrabold uppercase tracking-wider text-[#073B65]/75">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]" aria-hidden="true"></span>
                        {{ __('Dept:') }}
                    </span>

                    <button type="button" wire:click="$set('selectedDepartment', '')"
                        aria-pressed="{{ $selectedDepartment === '' ? 'true' : 'false' }}"
                        class="cursor-pointer rounded-full px-3 py-1 text-[11px] font-semibold transition {{ $selectedDepartment === ''
                            ? 'bg-[#073B65] text-white ring-1 ring-[#F4C542]'
                            : 'border border-slate-200 bg-slate-50 text-slate-700 hover:border-[#019ed5]/50 hover:bg-sky-50 hover:text-[#073B65]' }}">
                        {{ __('All') }} ({{ $departments->count() }})
                    </button>

                    @foreach ($departments as $dept)
                    <button type="button" wire:click="selectDepartment('{{ $dept->id }}')"
                        aria-pressed="{{ (string) $selectedDepartment === (string) $dept->id ? 'true' : 'false' }}"
                        class="cursor-pointer rounded-full px-3 py-1 text-[11px] font-semibold transition {{ (string) $selectedDepartment === (string) $dept->id
                                ? 'bg-[#073B65] text-white ring-1 ring-[#F4C542]'
                                : 'border border-slate-200 bg-slate-50 text-slate-700 hover:border-[#019ed5]/50 hover:bg-sky-50 hover:text-[#073B65]' }}">
                        {{ $dept->code ?: $dept->name }}
                        @if ($dept->code)
                        <span class="hidden opacity-75 lg:inline">· {{ Str::limit($dept->name, 16) }}</span>
                        @endif
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Directory Count & Loading Indicator --}}
        <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-xs">
            <div class="inline-flex items-center gap-2 text-slate-600">
                <span class="h-2 w-2 rounded-full bg-[#019ed5]" aria-hidden="true"></span>
                <span>
                    {{ __('Showing') }} <span class="font-bold text-[#073B65]">{{ $totalMatches }}</span>
                    {{ Str::plural('extension', $totalMatches) }}
                    {{ __('across') }} <span class="font-bold text-[#073B65]">{{ $groupedDepartments->count() }}</span>
                    {{ Str::plural('department', $groupedDepartments->count()) }}
                </span>
            </div>

            <div wire:loading role="status" aria-live="polite"
                class="inline-flex items-center gap-1.5 font-semibold text-[#075985]">
                <svg class="h-3.5 w-3.5 animate-spin text-[#019ed5]" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span>{{ __('Updating directory...') }}</span>
            </div>
        </div>

        {{-- Departmental Extension Tables --}}
        @forelse ($groupedDepartments as $departmentId => $deptExtensions)
        @php
        $department = $deptExtensions->first()->department;
        @endphp

        <section wire:key="dept-section-{{ $departmentId }}"
            class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm ring-1 ring-slate-900/[0.02]">
            {{-- Compact Department Banner --}}
            <div
                class="relative overflow-hidden bg-gradient-to-r from-[#073B65] via-[#075985] to-[#019ed5] px-4 py-2.5 text-white">
                <div class="relative flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="h-3.5 w-1 rounded-full bg-[#F4C542]" aria-hidden="true"></span>
                        <h2 class="text-sm font-extrabold tracking-wide text-white">
                            {{ $department->name }}
                        </h2>
                        @if ($department->code)
                        <span
                            class="rounded border border-[#F4C542]/50 bg-[#04233d]/55 px-1.5 py-0.5 font-mono text-[10px] font-bold text-[#F4C542]">
                            {{ $department->code }}
                        </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2.5 text-[11px] text-sky-100">
                        @if ($department->block)
                        <span class="hidden items-center gap-1 font-medium text-white/90 sm:inline-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#F4C542]" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            {{ $department->block }}
                        </span>
                        @endif
                        <span
                            class="rounded-full border border-white/20 bg-white/15 px-2 py-0.5 text-[10px] font-bold text-white">
                            {{ $deptExtensions->count() }} {{ Str::plural('ext', $deptExtensions->count()) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Compact Extensions Table --}}
            {{-- Extensions Tiles / Cards Grid --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($deptExtensions as $ext)
                <article wire:key="ext-card-{{ $ext->id }}" x-data="{
                copied: false,
                copyExt(val) {
                    if (!val) return;
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(String(val)).catch(() => {});
                    } else {
                        const el = document.createElement('textarea');
                        el.value = String(val);
                        el.setAttribute('readonly', '');
                        el.style.position = 'absolute';
                        el.style.left = '-9999px';
                        document.body.appendChild(el);
                        el.select();
                        document.execCommand('copy');
                        document.body.removeChild(el);
                    }
                    this.copied = true;
                    setTimeout(() => this.copied = false, 1500);
                }
            }" class="group flex flex-col justify-between rounded-xl border border-slate-200/90 bg-white p-3.5 shadow-2xs transition hover:border-[#009ED8]/50 hover:shadow-md">
                    <div>
                        {{-- Top Row: Extension Dial Tile & Type Badge --}}
                        <div class="flex items-start justify-between gap-2.5">
                            <button type="button" data-ext="{{ $ext->extension_number }}"
                                @click="copyExt($el.dataset.ext)"
                                :title="copied ? '{{ __('Copied extension') }} {{ $ext->extension_number }}' : '{{ __('Copy extension') }} {{ $ext->extension_number }}'"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-lg border px-3 py-1.5 text-white shadow-2xs transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#009ED8]/60"
                                :class="copied
                            ? 'border-emerald-500 bg-emerald-600'
                            : 'border-[#005f82]/20 bg-[#005f82] hover:bg-[#009ED8]'">
                                <svg x-show="!copied" xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 shrink-0 text-[#F4C542]" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <svg x-show="copied" x-cloak xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 shrink-0 text-white" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span x-show="!copied"
                                    class="font-mono text-sm font-extrabold tracking-wider tabular-nums text-white">
                                    {{ $ext->extension_number }}
                                </span>
                                <span x-show="copied" x-cloak
                                    class="font-mono text-xs font-extrabold uppercase tracking-wider text-white">
                                    {{ __('Copied') }}
                                </span>
                            </button>

                            @if ($ext->users->isEmpty())
                            <span
                                class="rounded-full border border-sky-200 bg-sky-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#005f82]">
                                {{ __('Shared Line') }}
                            </span>
                            @elseif ($ext->users->count() > 1)
                            <span
                                class="rounded-full border border-[#F4C542]/70 bg-[#F4C542]/20 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#005f82]">
                                {{ __('Group Line') }}
                            </span>
                            @endif
                        </div>
                        {{-- Assigned Staff or Shared Line --}}
                        <div class="mt-3 space-y-2">
                            @if ($ext->users->isNotEmpty())
                            @foreach ($ext->users as $staff)
                            <div class="flex items-start gap-2.5">
                                <span
                                    class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#005f82]/10 text-[11px] font-extrabold text-[#005f82]">
                                    {{ Str::upper(Str::substr($staff->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <p class="truncate text-xs font-bold text-slate-900">{{ $staff->name }}</p>
                                        @if ($ext->users->count() > 1 && $staff->pivot->is_primary)
                                        <span
                                            class="rounded-full border border-[#F4C542] bg-[#F4C542]/20 px-1.5 py-0.5 text-[9px] font-bold uppercase leading-none text-[#005f82]">
                                            {{ __('Primary') }}
                                        </span>
                                        @endif
                                    </div>
                                    <p class="truncate text-[11px] text-slate-500">
                                        {{ $staff->job_title ?: __('Staff Member') }}
                                    </p>
                                </div>
                            </div>
                            @endforeach

                            @if ($ext->line_label)
                            <p class="border-l-2 border-[#F4C542] pl-2 text-[11px] font-semibold text-[#005f82]">
                                {{ $ext->line_label }}
                            </p>
                            @endif
                            @else
                            <div class="flex items-start gap-2.5">
                                <span
                                    class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#009ED8]/15 text-[#005f82]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-900">
                                        {{ $ext->line_label ?: __('Shared Department Line') }}
                                    </p>
                                    <p class="text-[11px] text-slate-500">{{ __('Department reception / VoIP line') }}
                                    </p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Footer Location --}}
                    <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-2.5 text-[11px]">
                        @if ($ext->location)
                        <span class="inline-flex min-w-0 items-center gap-1 font-medium text-slate-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#009ED8]"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="truncate">{{ $ext->location }}</span>
                        </span>
                        @else
                        <span class="text-slate-400">{{ __('Location not set') }}</span>
                        @endif

                        <span class="shrink-0 text-[10px] font-semibold text-slate-400">{{ __('Click to copy') }}</span>
                    </div>
                </article>
                @endforeach
            </div>
        </section>
        @empty
        <div class="space-y-3 rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#073B65]/10 text-[#073B65]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                </svg>
            </div>
            <h3 class="text-sm font-extrabold text-[#073B65]">{{ __('No matching extensions found') }}</h3>
            <p class="mx-auto max-w-md text-xs text-slate-500">
                {{ __('Try adjusting your search keyword or clearing the selected department filter.') }}
            </p>
            @if ($search !== '' || $selectedDepartment !== '')
            <div class="pt-1">
                <button type="button" wire:click="clearFilters"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-[#073B65] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#052e50]">
                    {{ __('Reset Filters') }}
                </button>
            </div>
            @endif
        </div>
        @endforelse
    </div>
</div>