<?php

use App\Models\Department;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends Component {
    use WithPagination;

    #[Url]
    public string $search = '';

    public bool $showFormModal = false;
    public ?int $editingId = null;

    // Form fields
    public string $name = '';
    public string $code = '';
    public string $block = '';

    public ?string $statusMessage = null;
    public ?string $errorMessage = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEdit(int $departmentId): void
    {
        $department = Department::findOrFail($departmentId);

        $this->editingId = $department->id;
        $this->name = $department->name;
        $this->code = (string) ($department->code ?? '');
        $this->block = (string) ($department->block ?? '');

        $this->showFormModal = true;
    }

    public function save(): void
    {
        $this->errorMessage = null;

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('departments', 'code')->ignore($this->editingId),
            ],
            'block' => ['nullable', 'string', 'max:120'],
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'code' => strtoupper(trim($validated['code'])) ?: null,
            'block' => trim($validated['block']) ?: null,
        ];

        if ($this->editingId) {
            Department::findOrFail($this->editingId)->update($payload);
            $actionText = 'updated';
        } else {
            Department::create($payload);
            $actionText = 'created';
        }

        $this->showFormModal = false;
        $this->statusMessage = "Department \"{$payload['name']}\" {$actionText}.";
        $this->resetForm();
    }

    public function deleteDepartment(int $departmentId): void
    {
        $this->errorMessage = null;

        $department = Department::withCount('extensions')->findOrFail($departmentId);

        if ($department->extensions_count > 0) {
            $this->errorMessage = "Cannot delete \"{$department->name}\" while it still has {$department->extensions_count} extension(s) assigned.";
            return;
        }

        $name = $department->name;
        $department->delete();

        $this->statusMessage = "Department \"{$name}\" deleted.";
    }

    public function closeModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->name = '';
        $this->code = '';
        $this->block = '';
    }

    public function with(): array
    {
        $query = Department::query()
            ->withCount('extensions')
            ->when($this->search !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhere('code', 'like', $term)
                        ->orWhere('block', 'like', $term);
                });
            })
            ->orderBy('name');

        return [
            'departments' => $query->paginate(15),
        ];
    }
};
?>

<div>
    <div class="mx-auto max-w-6xl space-y-4 px-4 py-5 sm:px-8 lg:px-10">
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
        {{-- Header & Primary Action --}}
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/90 bg-white px-4 py-3.5 shadow-2xs">
            <div>
                <h1 class="text-base font-extrabold tracking-wide text-[#073B65] sm:text-lg">
                    Manage Departments
                </h1>
                <p class="text-xs text-slate-500">
                    Maintain academic and administrative departments, codes, and building blocks.
                </p>
            </div>

            <button type="button" wire:click="openCreate"
                class="inline-flex items-center gap-1.5 rounded-lg bg-[#073B65] px-3.5 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#075985]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#F4C542]" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>New Department</span>
            </button>
        </div>
        @if($statusMessage)
            <div class="flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800">
                <span>{{ $statusMessage }}</span>
                <button type="button" wire:click="$set('statusMessage', null)" class="text-emerald-700 hover:underline">
                    Dismiss
                </button>
            </div>
        @endif
        @if($errorMessage)
            <div class="flex items-center justify-between rounded-lg border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-semibold text-rose-800">
                <span>{{ $errorMessage }}</span>
                <button type="button" wire:click="$set('errorMessage', null)" class="text-rose-700 hover:underline">
                    Dismiss
                </button>
            </div>
        @endif

        {{-- Search Bar --}}
        <div class="rounded-xl border border-slate-200/90 bg-white p-3.5 shadow-2xs">
            <input type="text" wire:model.live.debounce.250ms="search"
                placeholder="Search department name, code (e.g. ICT, FIN), or block..."
                class="w-full rounded-lg border border-slate-300 bg-slate-50/70 px-3 py-2 text-xs font-medium text-slate-800 focus:border-[#019ed5] focus:bg-white focus:ring-2 focus:ring-[#019ed5]/20 focus:outline-none">
        </div>

        {{-- Departments Table --}}
        <div class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/90 text-[10px] font-bold uppercase tracking-wider text-[#073B65]">
                            <th class="py-2 px-4">Department</th>
                            <th class="py-2 px-4">Code</th>
                            <th class="hidden py-2 px-4 sm:table-cell">Block / Building</th>
                            <th class="py-2 px-4 text-center">Extensions</th>
                            <th class="py-2 px-4 text-right">Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($departments as $dept)
                            <tr class="transition hover:bg-sky-50/40">
                                <td class="py-2.5 px-4 font-bold text-slate-900">
                                    {{ $dept->name }}
                                </td>
                                <td class="py-2.5 px-4">
                                    @if($dept->code)
                                        <span class="rounded border border-[#073B65]/20 bg-sky-50 px-2 py-0.5 font-mono text-[11px] font-bold text-[#073B65]">
                                            {{ $dept->code }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="hidden py-2.5 px-4 text-slate-600 sm:table-cell">
                                    {{ $dept->block ?: '—' }}
                                </td>
                                <td class="py-2.5 px-4 text-center">
                                    <span class="inline-flex rounded-full bg-[#073B65]/10 px-2.5 py-0.5 font-mono text-[11px] font-bold tabular-nums text-[#073B65]">
                                        {{ $dept->extensions_count }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-4 text-right whitespace-nowrap">
                                    <button type="button" wire:click="openEdit({{ $dept->id }})"
                                        class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-[11px] font-bold text-[#073B65] transition hover:border-[#073B65] hover:bg-[#073B65] hover:text-white">
                                        Edit
                                    </button>
                                    <button type="button"
                                        wire:click="deleteDepartment({{ $dept->id }})"
                                        wire:confirm="Delete department {{ $dept->name }}?"
                                        class="ml-1 rounded-md border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 px-4 text-center text-xs text-slate-500">
                                    No departments match your search.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($departments->hasPages())
                <div class="border-t border-slate-100 px-4 py-2.5">
                    {{ $departments->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    @if($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#04233d]/60 p-4 backdrop-blur-2xs">
            <div class="w-full max-w-md overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#073B65] to-[#075985] px-4 py-3 text-white">
                    <h2 class="text-sm font-extrabold tracking-wide">
                        {{ $editingId ? 'Edit Department' : 'Create Department' }}
                    </h2>
                    <button type="button" wire:click="closeModal" class="text-xs font-bold text-sky-100 hover:text-white">
                        Close
                    </button>
                </div>

                <form wire:submit="save" class="space-y-3.5 p-4 text-xs">
                    <div>
                        <label class="mb-1 block font-bold text-[#073B65]">Department Name *</label>
                        <input type="text" wire:model="name" placeholder="e.g. Information & Communication Technology"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-900 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                        @error('name') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block font-bold text-[#073B65]">Department Code</label>
                            <input type="text" wire:model="code" placeholder="e.g. ICT"
                                class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 font-mono text-xs font-bold uppercase text-slate-900 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                            @error('code') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block font-bold text-[#073B65]">Block / Building</label>
                            <input type="text" wire:model="block" placeholder="e.g. Maritime Block B"
                                class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-900 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                            @error('block') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="closeModal"
                            class="rounded-lg border border-slate-300 bg-white px-3.5 py-1.5 font-bold text-slate-700 hover:bg-slate-50">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-lg bg-[#073B65] px-4 py-1.5 font-bold text-white hover:bg-[#075985]">
                            {{ $editingId ? 'Save Changes' : 'Create Department' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>