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
    {{-- <x-admin-nav /> --}}

    <div class="mx-auto max-w-6xl space-y-5 px-4 py-5 sm:px-8 lg:px-10">
        {{-- Executive Banner --}}
        <div class="relative overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs">
            <div class="h-1 w-full bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

            <div class="flex flex-col justify-between gap-4 px-5 py-4 sm:flex-row sm:items-center">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#075985]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                        Bandari Maritime Academy · VoIP Operations
                    </div>
                    <h1 class="mt-0.5 text-lg font-extrabold tracking-tight text-[#073B65] sm:text-xl">
                        Telephony Directory Dashboard
                    </h1>
                    <p class="text-xs text-slate-500">
                        Overview of institutional extensions, department coverage, and assigned personnel.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.extensions') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#073B65] px-3.5 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#075985]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#F4C542]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Manage Extensions</span>
                    </a>
                    <a href="{{ route('admin.departments') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-[#073B65] transition hover:border-[#073B65] hover:bg-sky-50">
                        <span>Departments</span>
                    </a>
                    <a href="{{ route('admin.staff') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-[#073B65] transition hover:border-[#073B65] hover:bg-sky-50">
                        <span>Staff</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Extensions</span>
                    <span class="rounded-md bg-[#073B65]/10 px-2 py-0.5 font-mono text-[10px] font-bold text-[#073B65]">VOIP</span>
                </div>
                <div class="mt-2 font-mono text-2xl font-extrabold tabular-nums text-[#073B65]">
                    {{ $metrics['totalExtensions'] }}
                </div>
                <p class="mt-1 text-[11px] text-slate-500">
                    {{ $metrics['assignedExtensionsCount'] }} assigned to staff · {{ $metrics['sharedLinesCount'] }} shared/unassigned
                </p>
            </div>

            <div class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Departments</span>
                    <span class="rounded-md bg-[#019ed5]/15 px-2 py-0.5 font-mono text-[10px] font-bold text-[#075985]">UNITS</span>
                </div>
                <div class="mt-2 font-mono text-2xl font-extrabold tabular-nums text-[#073B65]">
                    {{ $metrics['totalDepartments'] }}
                </div>
                <p class="mt-1 text-[11px] text-slate-500">
                    Academic and administrative divisions
                </p>
            </div>

            <div class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Directory Staff</span>
                    <span class="rounded-md bg-emerald-50 px-2 py-0.5 font-mono text-[10px] font-bold text-emerald-700">USERS</span>
                </div>
                <div class="mt-2 font-mono text-2xl font-extrabold tabular-nums text-[#073B65]">
                    {{ $metrics['totalStaff'] }}
                </div>
                <p class="mt-1 text-[11px] text-slate-500">
                    Officers with directory profiles
                </p>
            </div>

            <div class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Shared / Unassigned</span>
                    <span class="rounded-md bg-[#F4C542]/25 px-2 py-0.5 font-mono text-[10px] font-bold text-[#073B65]">LINES</span>
                </div>
                <div class="mt-2 font-mono text-2xl font-extrabold tabular-nums text-[#073B65]">
                    {{ $metrics['sharedLinesCount'] }}
                </div>
                <p class="mt-1 text-[11px] text-slate-500">
                    Lines without individual staff attached
                </p>
            </div>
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
                                        <span class="rounded bg-[#F4C542]/25 px-1.5 py-0.2 text-[10px] font-bold text-[#073B65]">
                                            {{ $dept->shared_extensions_count }} shared
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <span class="shrink-0 rounded-md bg-[#073B65] px-2.5 py-1 font-mono text-xs font-extrabold tabular-nums text-white">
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
                            <tr class="border-b border-slate-100 bg-white text-[10px] font-bold uppercase tracking-wider text-slate-500">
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