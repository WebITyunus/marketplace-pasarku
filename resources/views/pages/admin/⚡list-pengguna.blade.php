<?php

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;



new class extends Component
{
    use WithPagination;

    // Modal
    public $showModal = false;
    public $modalType = null;
    public $selectedUser = null;

    // Form edit
    public $name = '';
    public $email = '';
    public $role;
    public $roles = [];
    public $is_active;

    // untuk pencarian
    public $search;
    public $active;

public function openModal($type, $userId)
{
    $this->modalType = $type;

    $user = User::with('usertoko')->findOrFail($userId);
    $this->selectedUser = $user;

    if ($type === 'edit') {
        $this->name = $user->name;
        $this->email = $user->email;

        // Ambil semua role yang tersedia
        $this->roles = Role::where('guard_name', 'web')
            ->pluck('name')
            ->toArray();

        // Ambil role user saat ini
        $this->role = $user->getRoleNames()->first();
    }

    $this->showModal = true;
}

    public function closeModal()
    {
        $this->showModal = false;
        $this->modalType = null;
        $this->selectedUser = null;

        $this->reset(['name', 'email']);
        $this->resetValidation();
    }


public function updateUser()
{
    $this->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($this->selectedUser->id),
        ],
        'role' => ['required', Rule::in($this->roles)],
        'is_active'=>['required']
    ]);

    $user = User::findOrFail($this->selectedUser->id);

    $user->update([
        'name' => $this->name,
        'email' => $this->email,
        'is_active' => $this->is_active,
    ]);

    // Ganti role user
    $user->syncRoles([$this->role]);

    $this->closeModal();

    session()->flash('success', 'Data user berhasil diperbarui.');
}

    public function suspendUser()
    {
        $user = User::findOrFail($this->selectedUser->id);

        $user->update([
            'is_active' => 0,
        ]);

        $this->closeModal();

        session()->flash('success', 'Pengguna berhasil dinonaktifkan.');
    }

    public function updateSearch(){
        $this->resetPage();
    }

public function render()

{
    $user = User::query()->with('usertoko');

    if ($this->search) {
        $user->where(function ($cari) {
        $cari->where('name','like','%' .$this->search . '%')
        ->orWhere('email','like','%' . $this->search . '%');
        });
    }

    if ($this->active) {
        $user->where('is_active',$this->active);
    }
    $pengguna = $user->paginate(10);

    $total = User::count();
    $totalusertoko = User::whereHas('usertoko')->count();
    $totalpembeli = User::whereDoesntHave('usertoko')->role('user')->count();

    return $this->view([
        'pengguna' => $pengguna,
        'total' => $total,
        'totalusertoko' => $totalusertoko,
        'totalpembeli' => $totalpembeli,
    ])->layout('layouts.admin');
}

};
?>

<div>

    {{-- It always seems impossible until it is done. - Nelson Mandela --}}


    {{-- ===================== OVERLAY (MOBILE) ===================== --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden" onclick="closeSidebar()"></div>

    {{-- ===================== SIDEBAR ===================== --}}
   @include('asidebar')

    {{-- ===================== MAIN WRAPPER ===================== --}}
    <div class="lg:pl-64">

        {{-- ===================== TOPBAR ===================== --}}
        <header class="sticky top-0 z-30 border-b border-line bg-cream/90 backdrop-blur-lg">
            <div class="flex h-14 items-center gap-3 px-4 sm:px-6">
                <button onclick="openSidebar()" class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm lg:hidden" aria-label="Menu">☰</button>

                <div class="hidden items-center gap-2 text-[13px] text-muted sm:flex">
                    <span>Admin</span>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Pengguna</span>
                </div>

                <div class="ml-auto hidden md:block">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" placeholder="Cari pengguna…"
                            class="w-64 rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                    </div>
                </div>

                <div class="ml-auto flex items-center gap-2 md:ml-0">
                    <button class="relative grid size-9 place-items-center rounded-lg border border-line bg-white text-sm transition hover:border-brand-500" aria-label="Notifikasi">
                        🔔
                        <span class="absolute -right-1 -top-1 grid size-4 place-items-center rounded-full bg-danger text-[9px] font-bold text-white">3</span>
                    </button>
                    <div class="grid size-9 place-items-center rounded-lg bg-gradient-to-br from-ink-800 to-ink-900 text-[11px] font-bold text-white">AD</div>
                </div>
            </div>
        </header>

        {{-- ===================== CONTENT ===================== --}}
        <main class="p-4 sm:p-6">

            {{-- heading --}}
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Daftar Pengguna</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Kelola akun pembeli & penjual di Pasarku.</p>
                </div>
                <button class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-[13px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
                    <span class="text-base leading-none">+</span> Tambah Pengguna
                </button>
            </div>

            {{-- ===================== SUMMARY CARDS ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Pengguna</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">{{ $total }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">👥</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 5,2%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Penjual (Punya Toko)</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-mint">{{ $totalusertoko }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">🏪</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 8,1%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Pembeli Saja</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-info">{{ $totalpembeli }}
                            </div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-[#EEF2FF] text-base text-info">🛍️</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 3,4%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Baru Bulan Ini</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-warn">342</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-warn/10 text-base text-warn">✨</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 12,8%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>
            </div>

            {{-- ===================== FILTER BAR ===================== --}}
            <div class="mb-4 rounded-2xl border border-line bg-white p-3 sm:p-4">
                <form action="#" method="GET">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto_auto_auto]">

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                            </svg>
                            <input wire:model.live.debounce.300ms="search" type="text" name="search" placeholder="Cari nama atau email pengguna…"
                                class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        </div>

                        {{-- role --}}
                        <select wire:model.live.debounce.300ms="role" name="role" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Role</option>
                            <option value="seller">Penjual</option>
                            <option value="buyer">Pembeli</option>
                        </select>

                        {{-- email verified --}}
                        <select wire:model.live.deboounce.300ms="active" name="verified" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua</option>
                            <option value="1">aktif</option>
                            <option value="0">tidak aktif</option>
                        </select>

                        {{-- status --}}
                        <select name="status" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="suspended">Suspended</option>
                            <option value="banned">Banned</option>
                        </select>

                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-brand-600 sm:flex-none">
                                Terapkan
                            </button>
                            <a href="#" class="grid place-items-center rounded-lg border border-line px-3 py-2 text-[13px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ===================== BULK ACTION + COUNT ===================== --}}
            <div class="mb-3 flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2 text-[12.5px] text-muted">
                    <span>Menampilkan</span>
                    <strong class="font-bold text-ink-900">1–10</strong>
                    <span>dari</span>
                    <strong class="font-bold text-ink-900">12.580</strong>
                    <span>pengguna</span>
                </div>

                <div id="bulkActions" class="ml-auto hidden items-center gap-2">
                    <span class="text-[12.5px] font-semibold text-ink-900"><span id="selectedCount">0</span> dipilih</span>
                    <button class="rounded-lg bg-info px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-info/90">✉️ Kirim Email</button>
                    <button class="rounded-lg bg-warn px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-warn/90">⏸ Suspend</button>
                    <button class="rounded-lg bg-danger px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-danger/90">🚫 Ban</button>
                </div>
            </div>
@if (session()->has('success'))
    <div class="mb-4 rounded-xl border border-mint/20 bg-mint/10 px-4 py-3 text-sm font-medium text-mint">
        {{ session('success') }}
    </div>
@endif
            {{-- ===================== TABLE ===================== --}}
            <div class="overflow-hidden rounded-2xl border border-line bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-line bg-cream/50">
                            <tr class="text-[11.5px] font-bold uppercase tracking-wider text-muted">
                                <th class="w-10 px-3 py-3 sm:px-4">
                                    <input type="checkbox" id="selectAll" class="size-4 rounded border-line accent-brand-500">
                                </th>
                                <th class="px-3 py-3 sm:px-4">Pengguna</th>
                                <th class="px-3 py-3">Role</th>
                                <th class="hidden px-3 py-3 sm:table-cell">Verifikasi</th>
                                <th class="hidden px-3 py-3 md:table-cell">Toko</th>
                                <th class="hidden px-3 py-3 lg:table-cell">Terdaftar</th>
                                <th class="px-3 py-3 text-right sm:px-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-line">

                            {{-- ROW 1: penjual verified --}}
                            @forelse ($pengguna as $us )
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="relative">
                                            <div class="grid size-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-[11px] font-bold text-white">RA</div>
                                            <span class="absolute -bottom-0.5 -right-0.5 size-3 rounded-full border-2 border-white bg-mint" title="Online"></span>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">{{ $us->name }}</div>
                                            <div class="truncate text-[11px] text-muted">{{ $us->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2 py-0.5 text-[10.5px] font-bold text-brand-600">
                                        🏪 {{ $us->getRoleNames()->first() }}
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 sm:table-cell">
                                       @if ($us->is_active == 1)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10.5px] font-bold text-mint">
                                        <span class="size-1.5 rounded-full bg-mint"></span>Verivied
                                       @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10.5px] font-bold text-danger">
                                        <span class="size-1.5 rounded-full bg-danger"></span>Verivied
                                       @endif
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <a href="#" class="inline-flex items-center gap-1 text-[12px] font-medium text-brand-500 hover:text-brand-600">
                                        {{ $us->usertoko->slug ?? 'kosong' }}
                                    </a>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">{{ $us->created_at }}</td>

<td class="px-3 py-3 text-right sm:px-4">
    <div class="flex items-center justify-end gap-1">

        {{-- untuk detail --}}
        <button
            wire:click="openModal('detail', {{ $us->id }})"
            class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500"
            title="Detail">
            👁️
        </button>

        {{-- untuk edit  --}}
        <button
            wire:click="openModal('edit', {{ $us->id }})"
            class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500"
            title="Edit">
            ✏️
        </button>

        {{-- untuk suspend --}}
        <button
            wire:click="openModal('suspend', {{ $us->id }})"
            class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-warn hover:text-warn"
            title="Suspend">
            ⏸
        </button>

    </div>
</td>

                            </tr>
            @endforeach



                        </tbody>
                    </table>
                </div>

                {{-- ===================== PAGINATION ===================== --}}
                {{-- <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-4 py-3">
                    <div class="text-[12px] text-muted">
                        Halaman <strong class="text-ink-900">1</strong> dari <strong class="text-ink-900">1.258</strong>
                    </div>
                    <nav class="flex items-center gap-1" aria-label="Pagination">
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500" disabled>‹</button>
                        <button class="grid size-8 place-items-center rounded-lg bg-brand-500 text-[12px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">1</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">2</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">3</button>
                        <span class="px-1 text-[12px] text-muted">…</span>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">1.258</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">›</button>
                    </nav>
                </div> --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-4 py-3">

    <div class="text-xs text-muted">
        Menampilkan {{ $pengguna->firstItem() ?? 0 }}
        - {{ $pengguna->lastItem() ?? 0 }}
        dari {{ $pengguna->total() }} pengguna
    </div>

    {{ $pengguna->links() }}

</div>
            </div>

            {{-- info tambahan --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Tips:</strong> Role <em>Penjual</em> otomatis diberikan setelah user mendaftarkan toko dan diverifikasi. Role <em>Pembeli</em> bisa langsung belanja tanpa toko.
                </div>
            </div>

        </main>

        {{-- ===================== FOOTER ===================== --}}
        <footer class="mt-6 border-t border-line bg-white py-4">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 text-[12px] text-muted sm:px-6">
                <span>© 2026 Pasarku Admin. All rights reserved.</span>
                <div class="flex gap-5">
                    <a href="#" class="transition hover:text-brand-500">Bantuan</a>
                    <a href="#" class="transition hover:text-brand-500">Syarat</a>
                    <a href="#" class="transition hover:text-brand-500">Privasi</a>
                </div>
            </div>
        </footer>


{{-- ===================== MODAL ===================== --}}

@if ($showModal && $selectedUser)

<div
    class="fixed inset-0 z-[100] flex items-center justify-center bg-ink-900/50 p-4 backdrop-blur-sm"
    wire:click.self="closeModal"
    x-data
    @keydown.escape.window="$wire.closeModal()"
>
    <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-line bg-white shadow-2xl">

        {{-- HEADER --}}
        <div class="flex items-center justify-between border-b border-line px-6 py-4">

            <div>
                <h2 class="text-base font-bold text-ink-900">
                    @if ($modalType === 'detail')
                        Detail Pengguna
                    @elseif ($modalType === 'edit')
                        Edit Pengguna
                    @else
                        Suspend Pengguna
                    @endif
                </h2>

                <p class="mt-0.5 text-xs text-muted">
                    Kelola informasi akun pengguna Pasarku
                </p>
            </div>

            <button
                wire:click="closeModal"
                class="grid size-8 place-items-center rounded-lg text-muted transition hover:bg-cream hover:text-danger"
            >
                ✕
            </button>

        </div>

        {{-- BODY --}}
        <div class="p-6">

            {{-- ================= DETAIL ================= --}}
            @if ($modalType === 'detail')

                <div class="mb-5 flex items-center gap-4">

                    <div class="grid size-14 place-items-center rounded-full bg-brand-50 text-xl font-bold text-brand-500">
                        {{ strtoupper(substr($selectedUser->name, 0, 1)) }}
                    </div>

                    <div>
                        <h3 class="font-bold text-ink-900">
                            {{ $selectedUser->name }}
                        </h3>

                        <p class="text-xs text-muted">
                            {{ $selectedUser->email }}
                        </p>

                        <span class="mt-1 inline-flex rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-600">
                            {{ $selectedUser->getRoleNames()->join(', ') ?: 'Belum memiliki role' }}
                        </span>
                    </div>

                </div>

                <div class="space-y-3">

                    <div class="flex justify-between border-b border-line pb-3">
                        <span class="text-sm text-muted">Nama Lengkap</span>
                        <span class="text-sm font-semibold text-ink-900">
                            {{ $selectedUser->name }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b border-line pb-3">
                        <span class="text-sm text-muted">Email</span>
                        <span class="text-sm font-semibold text-ink-900">
                            {{ $selectedUser->email }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b border-line pb-3">
                        <span class="text-sm text-muted">Role</span>
                        <span class="text-sm font-semibold text-ink-900">
                            {{ $selectedUser->getRoleNames()->join(', ') ?: '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b border-line pb-3">
                        <span class="text-sm text-muted">Nama Toko</span>
                        <span class="text-sm font-semibold text-ink-900">
                            {{ $selectedUser->usertoko?->name ?? '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b border-line pb-3">
                        <span class="text-sm text-muted">Verifikasi Email</span>

                        <span class="text-sm font-semibold {{ $selectedUser->email_verified_at ? 'text-mint' : 'text-warn' }}">
                            {{ $selectedUser->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-sm text-muted">Tanggal Bergabung</span>
                        <span class="text-sm font-semibold text-ink-900">
                            {{ $selectedUser->created_at?->format('d M Y') }}
                        </span>
                    </div>

                </div>

            {{-- ================= EDIT ================= --}}
            @elseif ($modalType === 'edit')

                <form wire:submit="updateUser" class="space-y-4">

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-ink-900">
                            Nama Pengguna
                        </label>

                        <input
                            type="text"
                            wire:model="name"
                            class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"
                        >

                        @error('name')
                            <span class="mt-1 block text-xs text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-ink-900">
                            Email
                        </label>

                        <input
                            type="email"
                            wire:model="email"
                            class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"
                        >

                        @error('email')
                            <span class="mt-1 block text-xs text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
    <label class="block text-sm font-medium mb-2">
        Role User
    </label>

    <select
        wire:model="role"
        class="w-full rounded-xl border border-line bg-white px-4 py-3
               focus:outline-none focus:ring-2 focus:ring-brand-500"
    >
        <option value="">Pilih Role</option>

        @foreach ($roles as $item)
            <option value="{{ $item }}">
                {{ ucfirst($item) }}
            </option>
        @endforeach
    </select>

    @error('role')
        <span class="text-sm text-red-500">{{ $message }}</span>
    @enderror
</div>

                    <div>
    <label class="block text-sm font-medium mb-2">
        Activasi
    </label>

    <select
        wire:model="is_active"
        class="w-full rounded-xl border border-line bg-white px-4 py-3
               focus:outline-none focus:ring-2 focus:ring-brand-500"
    >
        <option value="">Pilih</option>
        <option value="1">aktifkan</option>
        <option value="0">Non Aktifkan</option>
    </select>

</div>

                    <div class="flex justify-end gap-2 border-t border-line pt-4">

                        <button
                            type="button"
                            wire:click="closeModal"
                            class="rounded-lg border border-line px-4 py-2 text-xs font-semibold text-muted hover:bg-cream"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="rounded-lg bg-brand-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50"
                        >
                            <span wire:loading.remove wire:target="updateUser">
                                Simpan Perubahan
                            </span>

                            <span wire:loading wire:target="updateUser">
                                Menyimpan...
                            </span>
                        </button>

                    </div>

                </form>

            {{-- ================= SUSPEND ================= --}}
            @elseif ($modalType === 'suspend')

                <div class="text-center">

                    <div class="mx-auto mb-4 grid size-14 place-items-center rounded-full bg-warn/10 text-2xl">
                        ⏸
                    </div>

                    <h3 class="text-base font-bold text-ink-900">
                        Suspend Pengguna?
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Kamu akan menonaktifkan akun
                        <strong class="text-ink-900">
                            {{ $selectedUser->name }}
                        </strong>.
                        Pengguna tidak dapat menggunakan akun selama statusnya dinonaktifkan.
                    </p>

                </div>

                <div class="mt-6 flex justify-end gap-2">

                    <button
                        wire:click="closeModal"
                        class="rounded-lg border border-line px-4 py-2 text-xs font-semibold text-muted hover:bg-cream"
                    >
                        Batal
                    </button>

                    <button
                        wire:click="suspendUser"
                        wire:loading.attr="disabled"
                        class="rounded-lg bg-warn px-4 py-2 text-xs font-semibold text-white transition hover:bg-warn/90 disabled:opacity-50"
                    >
                        <span wire:loading.remove wire:target="suspendUser">
                            Ya, Suspend
                        </span>

                        <span wire:loading wire:target="suspendUser">
                            Memproses...
                        </span>
                    </button>

                </div>

            @endif

        </div>

        {{-- FOOTER KHUSUS DETAIL --}}
        @if ($modalType === 'detail')
            <div class="flex justify-end border-t border-line px-6 py-4">

                <button
                    wire:click="closeModal"
                    class="rounded-lg bg-brand-500 px-5 py-2 text-xs font-semibold text-white transition hover:bg-brand-600"
                >
                    Tutup
                </button>

            </div>
        @endif

    </div>
</div>

@endif


    </div>



</div>
