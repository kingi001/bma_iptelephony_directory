<?php

use App\Models\Extension;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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

    // Staff fields
    public string $name = '';
    public string $email = '';
    public string $job_title = '';
    public string $password = '';

    /** @var array<int, int|string> */
    public array $selectedExtensions = [];

    /** @var array<int, bool> */
    public array $primaryExtensions = [];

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

    public function openEdit(int $userId): void
    {
        $this->errorMessage = null;
        $staff = User::with('extensions')->findOrFail($userId);

        $this->editingId = $staff->id;
        $this->name = $staff->name;
        $this->email = (string) ($staff->email ?? '');
        $this->job_title = (string) ($staff->job_title ?? '');
        $this->password = '';

        $this->selectedExtensions = $staff->extensions->pluck('id')->map(fn ($id) => (int) $id)->all();
        $this->primaryExtensions = [];

        foreach ($staff->extensions as $extension) {
            $this->primaryExtensions[(int) $extension->id] = (bool) $extension->pivot->is_primary;
        }

        $this->showFormModal = true;
    }

    public function save(): void
    {
        $this->errorMessage = null;

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($this->editingId),
            ],
            'job_title' => ['nullable', 'string', 'max:120'],
            'password' => [
                $this->editingId ? 'nullable' : 'required',
                'string',
                'min:8',
            ],
            'selectedExtensions' => ['array'],
            'selectedExtensions.*' => ['integer', 'exists:extensions,id'],
        ];

        $validated = $this->validate($rules);

        $payload = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']) ?: null,
            'job_title' => trim($validated['job_title']) ?: null,
        ];

        if ($this->editingId) {
            $staff = User::findOrFail($this->editingId);

            if (filled($this->password)) {
                $payload['password'] = Hash::make($this->password);
            }

            $staff->update($payload);
            $actionText = 'updated';
        } else {
            $payload['password'] = Hash::make($this->password ?: Str::random(16));
            $staff = User::create($payload);
            $actionText = 'created';
        }

        $syncData = [];
        $extensionIds = array_values(array_unique(array_map('intval', $this->selectedExtensions)));

        foreach ($extensionIds as $extensionId) {
            $syncData[$extensionId] = [
                'is_primary' => (bool) ($this->primaryExtensions[$extensionId] ?? false),
            ];
        }

        $staff->extensions()->sync($syncData);

        $this->showFormModal = false;
        $this->statusMessage = "Staff record for \"{$staff->name}\" {$actionText}.";
        $this->resetForm();
    }

    public function deleteStaff(int $userId): void
    {
        $this->errorMessage = null;

        if (auth()->id() === $userId) {
            $this->errorMessage = 'You cannot delete the account you are currently signed in with.';
            return;
        }

        $staff = User::findOrFail($userId);
        $name = $staff->name;

        $staff->extensions()->detach();
        $staff->delete();

        $this->statusMessage = "Staff record for \"{$name}\" removed.";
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
        $this->email = '';
        $this->job_title = '';
        $this->password = '';
        $this->selectedExtensions = [];
        $this->primaryExtensions = [];
    }

    public function with(): array
    {
        $query = User::query()
            ->with(['extensions.department'])
            ->when($this->search !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('job_title', 'like', $term)
                        ->orWhereHas('extensions', fn ($e) => $e->where('extension_number', 'like', $term)->orWhere('line_label', 'like', $term));
                });
            })
            ->orderBy('name');

        return [
            'staffMembers' => $query->paginate(15),
            'extensions' => Extension::with('department')->orderBy('extension_number')->get(),
        ];
    }
};
?>

<div>
    <div class="mx-auto max-w-6xl space-y-4 px-4 py-5 sm:px-8 lg:px-10">
        {{-- Header & Primary Action --}}
        {{-- Staff Header Banner --}}
        <div class="relative overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs">
            <div class="h-1 w-full bg-gradient-to-r from-[#073B65] via-[#019ed5] to-[#F4C542]"></div>

            <div class="flex flex-col justify-between gap-4 px-5 py-4 sm:flex-row sm:items-center">
                <div>
                    <div
                        class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#075985]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F4C542]"></span>
                        Bandari Maritime Academy · Personnel Directory
                    </div>
                    <h1 class="mt-0.5 text-lg font-extrabold tracking-tight text-[#073B65] sm:text-xl">
                        Staff &amp; Extension Assignments
                    </h1>
                    <p class="text-xs text-slate-500">
                        Maintain staff designations, directory profiles, and primary or secondary extension assignments.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" wire:click="openCreate"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#073B65] px-3.5 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#075985]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#F4C542]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>New Staff</span>
                    </button>
                    <a href="{{ route('admin.extensions') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-[#073B65] transition hover:border-[#073B65] hover:bg-sky-50">
                        <span>Extensions</span>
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

        @if($errorMessage)
        <div
            class="flex items-center justify-between rounded-lg border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-semibold text-rose-800">
            <span>{{ $errorMessage }}</span>
            <button type="button" wire:click="$set('errorMessage', null)" class="text-rose-700 hover:underline">
                Dismiss
            </button>
        </div>
        @endif

        {{-- Search Bar --}}
        <div class="rounded-xl border border-slate-200/90 bg-white p-3.5 shadow-2xs">
            <input type="text" wire:model.live.debounce.250ms="search"
                placeholder="Search staff name, designation, email, or extension number..."
                class="w-full rounded-lg border border-slate-300 bg-slate-50/70 px-3 py-2 text-xs font-medium text-slate-800 focus:border-[#019ed5] focus:bg-white focus:ring-2 focus:ring-[#019ed5]/20 focus:outline-none">
        </div>

        {{-- Staff Table --}}
        <div class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr
                            class="border-b border-slate-200 bg-slate-50/90 text-[10px] font-bold uppercase tracking-wider text-[#073B65]">
                            <th class="py-2 px-4">Staff Member</th>
                            <th class="hidden py-2 px-4 md:table-cell">Designation</th>
                            <th class="py-2 px-4">Assigned Extensions</th>
                            <th class="py-2 px-4 text-right">Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($staffMembers as $staff)
                        <tr class="transition hover:bg-sky-50/40">
                            <td class="py-2.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <span
                                        class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#073B65]/10 text-[10px] font-bold text-[#073B65]">
                                        {{ Str::upper(Str::substr($staff->name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $staff->name }}</div>
                                        @if($staff->email)
                                        <div class="text-[11px] text-slate-500">{{ $staff->email }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="hidden py-2.5 px-4 text-slate-700 md:table-cell">
                                {{ $staff->job_title ?: '—' }}
                            </td>

                            <td class="py-2.5 px-4">
                                @if($staff->extensions->isNotEmpty())
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($staff->extensions as $ext)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-md border border-[#073B65]/20 bg-[#073B65] px-2 py-0.5 font-mono text-[11px] font-bold text-white">
                                        {{ $ext->extension_number }}
                                        @if($ext->department?->code)
                                        <span class="text-[10px] font-normal text-sky-200">· {{ $ext->department->code
                                            }}</span>
                                        @endif
                                        @if($ext->pivot->is_primary)
                                        <span
                                            class="rounded bg-[#F4C542] px-1 text-[9px] font-extrabold text-[#073B65]">Primary</span>
                                        @endif
                                    </span>
                                    @endforeach
                                </div>
                                @else
                                <span class="text-slate-400">No extensions assigned</span>
                                @endif
                            </td>

                            <td class="py-2.5 px-4 text-right whitespace-nowrap">
                                <button type="button" wire:click="openEdit({{ $staff->id }})"
                                    class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-[11px] font-bold text-[#073B65] transition hover:border-[#073B65] hover:bg-[#073B65] hover:text-white">
                                    Edit
                                </button>
                                <button type="button" wire:click="deleteStaff({{ $staff->id }})"
                                    wire:confirm="Remove staff record for {{ $staff->name }}?"
                                    class="ml-1 rounded-md border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 px-4 text-center text-xs text-slate-500">
                                No staff members match your search.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($staffMembers->hasPages())
            <div class="border-t border-slate-100 px-4 py-2.5">
                {{ $staffMembers->links() }}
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
                    {{ $editingId ? 'Edit Staff Member' : 'Create Staff Member' }}
                </h2>
                <button type="button" wire:click="closeModal" class="text-xs font-bold text-sky-100 hover:text-white">
                    Close
                </button>
            </div>

            <form wire:submit="save" class="space-y-3.5 p-4 text-xs">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block font-bold text-[#073B65]">Full Name *</label>
                        <input type="text" wire:model="name" placeholder="e.g. Amina Hassan"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-900 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                        @error('name') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block font-bold text-[#073B65]">Designation / Job Title</label>
                        <input type="text" wire:model="job_title" placeholder="e.g. Systems Administrator"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-900 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                        @error('job_title') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block font-bold text-[#073B65]">Email Address</label>
                        <input type="email" wire:model="email" placeholder="name@bma.ac.ke"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-900 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                        @error('email') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block font-bold text-[#073B65]">
                            {{ $editingId ? 'New Password (Optional)' : 'Password *' }}
                        </label>
                        <input type="password" wire:model="password"
                            placeholder="{{ $editingId ? 'Leave blank to keep current' : 'Minimum 8 characters' }}"
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-900 focus:border-[#019ed5] focus:bg-white focus:outline-none">
                        @error('password') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-1 block font-bold text-[#073B65]">Assigned Extensions &amp; Primary Line</label>
                    <div
                        class="max-h-40 space-y-1.5 overflow-y-auto rounded-lg border border-slate-200 bg-slate-50/60 p-2.5">
                        @foreach($extensions as $ext)
                        <div
                            class="flex items-center justify-between gap-2 rounded border border-slate-100 bg-white px-2.5 py-1.5">
                            <label class="flex items-center gap-2 font-medium text-slate-800 cursor-pointer">
                                <input type="checkbox" value="{{ $ext->id }}" wire:model.live="selectedExtensions"
                                    class="rounded border-slate-300 text-[#073B65] focus:ring-[#019ed5]">
                                <span class="font-mono font-bold text-[#073B65]">{{ $ext->extension_number }}</span>
                                @if($ext->department?->code)
                                <span class="text-[11px] text-slate-500">({{ $ext->department->code }})</span>
                                @endif
                                @if($ext->line_label)
                                <span class="text-[11px] text-slate-400">· {{ $ext->line_label }}</span>
                                @endif
                            </label>

                            @if(in_array((string) $ext->id, array_map('strval', $selectedExtensions), true))
                            <label
                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#075985] cursor-pointer">
                                <input type="checkbox" wire:model="primaryExtensions.{{ $ext->id }}"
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
                        {{ $editingId ? 'Save Changes' : 'Create Staff' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>