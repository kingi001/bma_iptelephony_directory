<?php

use App\Models\Department;
use App\Models\Extension;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends Component {
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $departmentFilter = '';

    public bool $showFormModal = false;
    public ?int $editingId = null;

    // Form fields
    public string $department_id = '';
    public string $extension_number = '';
    public string $line_label = '';
    public string $location = '';

    /** @var array<int, int|string> */
    public array $selectedUsers = [];

    /** @var array<int, bool> */
    public array $primaryUsers = [];

    public ?string $statusMessage = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDepartmentFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEdit(int $extensionId): void
    {
        $extension = Extension::with('users')->findOrFail($extensionId);

        $this->editingId = $extension->id;
        $this->department_id = (string) $extension->department_id;
        $this->extension_number = $extension->extension_number;
        $this->line_label = (string) ($extension->line_label ?? '');
        $this->location = (string) ($extension->location ?? '');

        $this->selectedUsers = $extension->users->pluck('id')->map(fn ($id) => (int) $id)->all();
        $this->primaryUsers = [];

        foreach ($extension->users as $user) {
            $this->primaryUsers[(int) $user->id] = (bool) $user->pivot->is_primary;
        }

        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'extension_number' => [
                'required',
                'string',
                'max:25',
                Rule::unique('extensions', 'extension_number')->ignore($this->editingId),
            ],
            'line_label' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'selectedUsers' => ['array'],
            'selectedUsers.*' => ['integer', 'exists:users,id'],
        ]);

        $payload = [
            'department_id' => (int) $validated['department_id'],
            'extension_number' => trim($validated['extension_number']),
            'line_label' => trim($validated['line_label']) ?: null,
            'location' => trim($validated['location']) ?: null,
        ];

        if ($this->editingId) {
            $extension = Extension::findOrFail($this->editingId);
            $extension->update($payload);
            $actionText = 'updated';
        } else {
            $extension = Extension::create($payload);
            $actionText = 'created';
        }

        $syncData = [];
        $userIds = array_values(array_unique(array_map('intval', $this->selectedUsers)));

        foreach ($userIds as $index => $userId) {
            $isPrimary = (bool) ($this->primaryUsers[$userId] ?? false);

            // If multiple users are attached and none is marked primary, default first to primary
            if (count($userIds) > 1 && !collect($userIds)->contains(fn ($id) => (bool) ($this->primaryUsers[$id] ?? false))) {
                $isPrimary = ($index === 0);
            }

            $syncData[$userId] = ['is_primary' => $isPrimary];
        }

        $extension->users()->sync($syncData);

        $this->showFormModal = false;
        $this->statusMessage = "Extension {$extension->extension_number} {$actionText}.";
        $this->resetForm();
    }

    public function deleteExtension(int $extensionId): void
    {
        $extension = Extension::findOrFail($extensionId);
        $number = $extension->extension_number;

        $extension->users()->detach();
        $extension->delete();

        $this->statusMessage = "Extension {$number} deleted.";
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
        $this->department_id = $this->departmentFilter ?: '';
        $this->extension_number = '';
        $this->line_label = '';
        $this->location = '';
        $this->selectedUsers = [];
        $this->primaryUsers = [];
    }

    public function with(): array
    {
        $query = Extension::query()
            ->with(['department', 'users'])
            ->when($this->departmentFilter !== '', function ($q) {
                $q->where('department_id', (int) $this->departmentFilter);
            })
            ->when($this->search !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('extension_number', 'like', $term)
                        ->orWhere('line_label', 'like', $term)
                        ->orWhere('location', 'like', $term)
                        ->orWhereHas('department', fn ($d) => $d->where('name', 'like', $term)->orWhere('code', 'like', $term))
                        ->orWhereHas('users', fn ($u) => $u->where('name', 'like', $term));
                });
            })
            ->orderBy('extension_number');

        return [
            'extensions' => $query->paginate(15),
            'departments' => Department::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
        ];
    }
};
?>

<div>
    <div class="mx-auto max-w-6xl space-y-4 px-4 py-5 sm:px-8 lg:px-10">
        {{-- Extensions Header Banner --}}
        <div class="relative overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs">
            <div class="h-1 w-full bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

            <div class="flex flex-col justify-between gap-4 px-5 py-4 sm:flex-row sm:items-center">
                <div>
                    <div
                        class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#075985]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                        Bandari Maritime Academy · VoIP Lines
                    </div>
                    <h1 class="mt-0.5 text-lg font-extrabold tracking-tight text-[#073B65] sm:text-xl">
                        Extensions Management
                    </h1>
                    <p class="text-xs text-slate-500">
                        Create, update, and assign internal VoIP extensions across departments and staff.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" wire:click="openCreate"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#073B65] px-3.5 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#075985]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#F4C542]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>New Extension</span>
                    </button>
                    <a href="{{ route('admin.departments') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-[#073B65] transition hover:border-[#073B65] hover:bg-sky-50">
                        <span>Departments</span>
                    </a>
                    <a href="{{ route('admin.dashboard') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-[#073B65] transition hover:border-[#073B65] hover:bg-sky-50">
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>
        </div>

        @if($statusMessage)
        <div
            class="flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800">
            <span>{{ $statusMessage }}</span>
            <button type="button" wire:click="$set('statusMessage', null)" class="text-emerald-700 hover:underline">
                Dismiss
            </button>
        </div>
        @endif

        {{-- Search & Department Filter --}}
        <div class="flex flex-col gap-2.5 rounded-xl border border-slate-200/90 bg-white p-3.5 shadow-2xs sm:flex-row">
            <input type="text" wire:model.live.debounce.250ms="search"
                placeholder="Search extension number, staff, line label, or location..."
                class="flex-1 rounded-lg border border-slate-300 bg-slate-50/70 px-3 py-2 text-xs font-medium text-slate-800 focus:border-[#019ed5] focus:bg-white focus:ring-2 focus:ring-[#019ed5]/20 focus:outline-none">

            <select wire:model.live="departmentFilter"
                class="rounded-lg border border-slate-300 bg-slate-50/70 px-3 py-2 text-xs font-semibold text-slate-700 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                <option value="{{ $dept->id }}">{{ $dept->name }} {{ $dept->code ? "({$dept->code})" : '' }}</option>
                @endforeach
            </select>
        </div>

        {{-- Extensions Table --}}
        <div class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr
                            class="border-b border-slate-200 bg-slate-50/90 text-[10px] font-bold uppercase tracking-wider text-[#073B65]">
                            <th class="py-2 px-4">Extension</th>
                            <th class="py-2 px-4">Department</th>
                            <th class="py-2 px-4">Assigned Staff / Line</th>
                            <th class="hidden py-2 px-4 sm:table-cell">Location</th>
                            <th class="py-2 px-4 text-right">Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($extensions as $ext)
                        <tr class="transition hover:bg-sky-50/40">
                            <td class="py-2.5 px-4 font-mono text-sm font-extrabold tabular-nums text-[#073B65]">
                                {{ $ext->extension_number }}
                            </td>
                            <td class="py-2.5 px-4 font-semibold text-slate-800">
                                {{ $ext->department?->name ?? '—' }}
                                @if($ext->department?->code)
                                <span class="ml-1 font-mono text-[10px] text-[#075985]">({{ $ext->department->code
                                    }})</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-4">
                                @if($ext->users->isNotEmpty())
                                <div class="flex flex-wrap gap-1">
                                    @foreach($ext->users as $staff)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-800">
                                        {{ $staff->name }}
                                        @if($staff->pivot->is_primary)
                                        <span
                                            class="rounded bg-[#F4C542]/40 px-1 text-[9px] font-bold text-[#073B65]">Primary</span>
                                        @endif
                                    </span>
                                    @endforeach
                                </div>
                                @endif
                                @if($ext->line_label)
                                <div class="mt-0.5 text-[11px] text-[#075985]">{{ $ext->line_label }}</div>
                                @elseif($ext->users->isEmpty())
                                <span class="text-slate-400">Shared Line</span>
                                @endif
                            </td>
                            <td class="hidden py-2.5 px-4 text-slate-600 sm:table-cell">
                                {{ $ext->location ?: '—' }}
                            </td>
                            <td class="py-2.5 px-4 text-right whitespace-nowrap">
                                <button type="button" wire:click="openEdit({{ $ext->id }})"
                                    class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-[11px] font-bold text-[#073B65] transition hover:border-[#073B65] hover:bg-[#073B65] hover:text-white">
                                    Edit
                                </button>
                                <button type="button" wire:click="deleteExtension({{ $ext->id }})"
                                    wire:confirm="Delete extension {{ $ext->extension_number }}?"
                                    class="ml-1 rounded-md border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 px-4 text-center text-xs text-slate-500">
                                No extensions match the current filter.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($extensions->hasPages())
            <div class="border-t border-slate-100 px-4 py-2.5">
                {{ $extensions->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    @if($showFormModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#04233d]/60 p-4 backdrop-blur-2xs">
        <div class="w-full max-w-lg overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
            <div
                class="flex items-center justify-between bg-gradient-to-r from-[#073B65] to-[#075985] px-4 py-3 text-white">
                <h2 class="text-sm font-extrabold tracking-wide">
                    {{ $editingId ? 'Edit Extension' : 'Create Extension' }}
                </h2>
                <button type="button" wire:click="closeModal" class="text-xs font-bold text-sky-100 hover:text-white">
                    Close
                </button>
            </div>

            <form wire:submit="save" class="space-y-3.5 p-4 text-xs">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block font-bold text-[#073B65]">Department *</label>
                        <select wire:model="department_id"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-800 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                            <option value="">Select department...</option>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}
                        </p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block font-bold text-[#073B65]">Extension Number *</label>
                        <input type="text" wire:model="extension_number" placeholder="e.g. 2104"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 font-mono text-xs font-bold text-slate-900 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                        @error('extension_number') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message
                            }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block font-bold text-[#073B65]">Line Label</label>
                        <input type="text" wire:model="line_label" placeholder="e.g. Helpdesk / Reception"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-800 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                        @error('line_label') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block font-bold text-[#073B65]">Office / Location</label>
                        <input type="text" wire:model="location" placeholder="e.g. Admin Block, Room 102"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-800 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                        @error('location') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-1 block font-bold text-[#073B65]">Assigned Staff &amp; Primary Line</label>
                    <div
                        class="max-h-40 space-y-1.5 overflow-y-auto rounded-lg border border-slate-200 bg-slate-50/60 p-2.5">
                        @foreach($users as $staff)
                        <div
                            class="flex items-center justify-between gap-2 rounded bg-white px-2.5 py-1.5 border border-slate-100">
                            <label class="flex items-center gap-2 font-medium text-slate-800 cursor-pointer">
                                <input type="checkbox" value="{{ $staff->id }}" wire:model.live="selectedUsers"
                                    class="rounded border-slate-300 text-[#073B65] focus:ring-[#019ed5]">
                                <span>{{ $staff->name }}</span>
                                @if($staff->job_title)
                                <span class="text-[11px] text-slate-400">· {{ $staff->job_title }}</span>
                                @endif
                            </label>

                            @if(in_array((string) $staff->id, array_map('strval', $selectedUsers), true))
                            <label
                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#075985] cursor-pointer">
                                <input type="checkbox" wire:model="primaryUsers.{{ $staff->id }}"
                                    class="rounded border-slate-300 text-[#073B65] focus:ring-[#F4C542]">
                                <span>Primary</span>
                            </label>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" wire:click="closeModal"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-1.5 font-bold text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="rounded-lg bg-[#073B65] px-4 py-1.5 font-bold text-white hover:bg-[#075985]">
                        {{ $editingId ? 'Save Changes' : 'Create Extension' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>