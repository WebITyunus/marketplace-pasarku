<?php

use App\Models\stores;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

new class extends Component
{
    use WithPagination;
        // Modal
    public $showModal = false;
    public $modalType = null;
    public $selectedUser = null;
// akhir modal

// edit data
public $name;
public $slug;
public $description;
public $phone;
public $whatsapp;
public $address;
public $district;
public $city;
public $province;
public $verification_status;
public $status;
public $verified_at;

// akhir edit data

//    untuk pencarian
   public $search;
   public $verification;
   public $state;

   public function updatingSearch()
{
    $this->resetPage();
}
public function updatingVerificationStatus()
{
    $this->resetPage();
}

public function updatingState()
{
    $this->resetPage();
}
// untuk pencarian


public function openmodal($type, $userId)
{
    $this->modalType = $type;

    $store = Stores::findOrFail($userId);
    $this->selectedUser = $store;

    if ($type === 'edit') {
        $this->name = $store->name;
        $this->slug = $store->slug;
        $this->description = $store->description;
        $this->phone = $store->phone;
         $this->whatsapp = $store->whatsapp;
        $this->address = $store->address;
        $this->district = $store->district;
        $this->city = $store->city;
        $this->province = $store->province;
        $this->verification_status = $store->verification_status;
        $this->status = $store->status;
        $this->verified_at = $store->verified_at;
    }

    $this->showModal = true;
}


public function update()
{
    $toko = Stores::findOrFail($this->selectedUser->id);

    $validated = $this->validate([
        'name' => 'required|string|max:255',

        'slug' => [
            'required',
            'string',
            'min:3',
            'max:255',
            Rule::unique('stores', 'slug')->ignore($toko->id),
        ],

        'description' => 'nullable|string|max:2000',
        'phone' => 'nullable|string|max:20',
        'whatsapp' => 'required|string|max:20',
        'address' => 'required|string',
        'district' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'province' => 'required|string|max:255',
        'verification_status' => 'required',
        'status' => 'required',
        'verified_at' => 'nullable',
    ]);
    try {
           $toko->update($validated);
            session()->flash('success','berhasil di update');
    } catch (\Throwable $th) {
        session()->flash('error','gagal di update' . $th->getMessage());
    }

    $this->showModal = false;

}

    public function closeModal()
    {
        $this->showModal = false;
        $this->modalType = null;
        $this->selectedUser = null;

        $this->reset();
        $this->resetValidation();
    }

public function render()
{

    $toko = Stores::query()->with('user');

        if ($this->search) {
            $toko->where(function ($q) {
                $q->where('name','like','%' . $this->search . '%')->orWhere('description','like','%' . $this->search . '%');
            });
        }
        if ($this->verification_status) {
            $toko->where('verification_status',$this->verification_status);
        }
        if ($this->status) {
        $toko->where('status',$this->status);
        }

        $data= $toko->paginate(10);

$totaltoko = Stores::count();
$totalverifikasi = Stores::where('verification_status', 'verified')->count();
$totalpending = Stores::where('verification_status', 'pending')->count();
$totalsuspend = Stores::where('status', 'suspended')->count();


    return $this->view([
        'data' => $data,
        'totaltoko'=>$totaltoko,
        'totalverifikasi'=>$totalverifikasi,
        'totalpending'=>$totalpending,
        'totalsuspend'=>$totalsuspend
    ])->layout('layouts.admin');
}
};
?>

<div>
    {{-- You must be the change you wish to see in the world. - Mahatma Gandhi --}}

    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden" onclick="closeSidebar()"></div>

    {{-- ===================== SIDEBAR ===================== --}}
   @include('asidebar')
    {{-- ===================== MAIN WRAPPER ===================== --}}
    <div class="lg:pl-64">

        {{-- ===================== TOPBAR ===================== --}}
        <header class="sticky top-0 z-30 border-b border-line bg-cream/90 backdrop-blur-lg">
            <div class="flex h-14 items-center gap-3 px-4 sm:px-6">
                <button onclick="openSidebar()" class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm lg:hidden" aria-label="Menu">☰</button>

                {{-- breadcrumb --}}
                <div class="hidden items-center gap-2 text-[13px] text-muted sm:flex">
                    <span>Admin</span>
                    <span class="text-muted/40">/</span>
                    <a href="#" class="transition hover:text-brand-500">Toko</a>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Manajemen</span>
                </div>

                {{-- search --}}
                <div class="ml-auto hidden md:block">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" placeholder="Cari toko, pengguna, produk…"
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
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Manajemen Toko</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Kelola semua toko penjual di Pasarku — verifikasi, suspend, atau hapus.</p>
                </div>
                <button class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-[13px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
                    <span class="text-base leading-none">+</span> Tambah Toko
                </button>
            </div>

            {{-- ===================== SUMMARY CARDS ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Toko</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">{{ $totaltoko }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">🏪</span>
                    </div>
                </div>
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Terverifikasi</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-mint">{{ $totalverifikasi }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">✓</span>
                    </div>
                </div>
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Pending</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-warn">{{ $totalpending }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-warn/10 text-base text-warn">⏳</span>
                    </div>
                </div>
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Suspended</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-danger">{{ $totalsuspend }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-danger/10 text-base text-danger">🚫</span>
                    </div>
                </div>
            </div>

            {{-- ===================== FILTER BAR ===================== --}}
            <div class="mb-4 rounded-2xl border border-line bg-white p-3 sm:p-4">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto_auto_auto]">

                        {{-- search --}}
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                            </svg>
                            <input wire:model.live.debounce.300ms="search" type="text" name="q" placeholder="Cari nama toko, slug, atau pemilik…"
                                class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        </div>

                        {{-- verification --}}
                        <select wire:model.live.debounce.300ms="verifikasi" name="verification" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Verifikasi</option>
                            <option value="pending">Pending</option>
                            <option value="verified">Terverifikasi</option>
                            <option value="rejected">Ditolak</option>
                        </select>

                        {{-- status --}}
                        <select wire:model.live.debounce.300ms="state" name="status" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Tidak Aktif</option>
                            <option value="suspended">Suspended</option>
                        </select>

                        {{-- province --}}
                        <select name="province" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Provinsi</option>
                            <option>DKI Jakarta</option>
                            <option>Jawa Barat</option>
                            <option>Jawa Tengah</option>
                            <option>Jawa Timur</option>
                            <option>Banten</option>
                            <option>DI Yogyakarta</option>
                            <option>Bali</option>
                        </select>

                        {{-- actions --}}
                        {{-- <div class="flex gap-2">
                            <button type="submit" class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-brand-600 sm:flex-none">
                                Terapkan
                            </button>
                            <a href="#" class="grid place-items-center rounded-lg border border-line px-3 py-2 text-[13px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">
                                Reset
                            </a>
                        </div> --}}
                    </div>
            </div>

            {{-- ===================== BULK ACTION + COUNT ===================== --}}
            <div class="mb-3 flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2 text-[12.5px] text-muted">
                    <span>Menampilkan</span>
                    <strong class="font-bold text-ink-900">1–10</strong>
                    <span>dari</span>
                    <strong class="font-bold text-ink-900">1.509</strong>
                    <span>toko</span>
                </div>

                <div id="bulkActions" class="ml-auto hidden items-center gap-2">
                    <span class="text-[12.5px] font-semibold text-ink-900"><span id="selectedCount">0</span> dipilih</span>
                    <button class="rounded-lg bg-mint px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-mint/90">✓ Verifikasi</button>
                    <button class="rounded-lg bg-warn px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-warn/90">⏸ Suspend</button>
                    <button class="rounded-lg bg-danger px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-danger/90">🗑 Hapus</button>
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
                                <th class="px-3 py-3 sm:px-4">Toko</th>
                                <th class="hidden px-3 py-3 lg:table-cell">Lokasi</th>
                                <th class="hidden px-3 py-3 md:table-cell">Kontak</th>
                                <th class="px-3 py-3">Verifikasi</th>
                                <th class="hidden px-3 py-3 sm:table-cell">Status</th>
                                <th class="hidden px-3 py-3 lg:table-cell">Terdaftar</th>
                                <th class="px-3 py-3 text-right sm:px-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-line">

                            {{-- ROW 1: pending --}}
                            <tr class="transition hover:bg-cream/30">
                                @forelse ($data as $to )
  <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-[11px] font-bold text-white">RG</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">{{ $to->name }}</div>
                                            <div class="truncate text-[11px] text-muted">pasarku.id/toko/{{ $to->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-3 py-3 lg:table-cell">
                                    <div class="text-[12.5px]">📍 {{ $to->address }}</div>
                                    <div class="text-[11px] text-muted">{{ $to->address }}</div>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <div class="text-[12.5px]">{{ $to->phone }}</div>
                                    <div class="text-[11px] text-muted">{{ $to->phone }}</div>
                                </td>
                                <td class="px-3 py-3">
@if ($to->verification_status === 'pending')
    <span class="inline-flex items-center gap-1 rounded-full bg-warn/10 px-2 py-0.5 text-[10.5px] font-bold text-warn">
        <span class="size-1.5 rounded-full bg-warn"></span> Pending
    </span>
@elseif ($to->verification_status === 'verified')
    <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10.5px] font-bold text-mint">
        <span class="size-1.5 rounded-full bg-mint"></span> Verified
    </span>
@else
    <span class="inline-flex items-center gap-1 rounded-full bg-danger/10 px-2 py-0.5 text-[10.5px] font-bold text-danger">
        <span class="size-1.5 rounded-full bg-danger"></span> Rejected
    </span>
@endif


                                </td>
                                <td class="hidden px-3 py-3 sm:table-cell">
                                    @if ($to->status == 'active')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-muted/10 px-2 py-0.5 text-[10.5px] font-bold text-muted">
                                         Aktif
                                    </span>
                                    @elseif ($to->status == 'inactive')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-muted/10 px-2 py-0.5 text-[10.5px] font-bold text-muted">
                                        Tidak Aktif
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-muted/10 px-2 py-0.5 text-[10.5px] font-bold text-muted">
                                        Suspended
                                    </span>
                                    @endif

                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">{{ $to->created_at }}</td>
                                <td class="px-3 py-3 text-right sm:px-4">
                                   <div class="flex items-center justify-end gap-1">


    <button
        wire:click="openmodal('detail',{{ $to->id }})"
        class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500"
        title="Detail"
    >
        👁️
    </button>

    <button
        wire:click="openmodal('edit',{{ $to->id }})"
        class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500"
        title="Edit"
    >
        ✏️
    </button>
</div>
                                </td>
                            </tr>

                                @endforeach

                            </tr>

                        </tbody>
                    </table>
                </div>

                {{-- ===================== PAGINATION ===================== --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-4 py-3">

    {{-- Informasi halaman --}}
    <div class="text-[12px] text-muted">
        Halaman
        <strong class="text-ink-900">{{ $data->currentPage() }}</strong>
        dari
        <strong class="text-ink-900">{{ $data->lastPage() }}</strong>
    </div>

    {{-- Navigasi pagination --}}
    <nav class="flex items-center gap-1" aria-label="Pagination">

        {{-- Previous --}}
        <button
            wire:click="previousPage"
            @disabled($data->onFirstPage())
            class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500 disabled:cursor-not-allowed disabled:opacity-40"
        >
            ‹
        </button>

        {{-- Nomor halaman --}}
        @foreach ($data->getUrlRange(
            max(1, $data->currentPage() - 2),
            min($data->lastPage(), $data->currentPage() + 2)
        ) as $page => $url)

            <button
                wire:click="gotoPage({{ $page }})"
                @class([
                    'grid size-8 place-items-center rounded-lg text-[12px] font-medium transition',
                    'bg-brand-500 font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]' => $data->currentPage() == $page,
                    'border border-line bg-white hover:border-brand-500 hover:text-brand-500' => $data->currentPage() != $page,
                ])
            >
                {{ $page }}
            </button>

        @endforeach

        {{-- Next --}}
        <button wire:click="nextPage"
         @disabled(!$data->hasMorePages()) class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500 disabled:cursor-not-allowed disabled:opacity-40">›
        </button>

    </nav>
</div>
            </div>

            {{-- info tambahan --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Tips:</strong> Gunakan checkbox di kiri untuk memilih banyak toko sekaligus, lalu terapkan aksi massal (Verifikasi / Suspend / Hapus) dari toolbar di atas tabel.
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
    {{-- Card modal: flex-col + max-height viewport supaya tidak terpotong di laptop --}}
    <div class="flex max-h-[calc(100dvh-2rem)] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-2xl">

        {{-- HEADER (selalu terlihat) --}}
        <div class="flex shrink-0 items-center justify-between border-b border-line px-6 py-4">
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
                type="button"
                wire:click="closeModal"
                aria-label="Tutup"
                class="grid size-8 place-items-center rounded-lg text-muted transition hover:bg-cream hover:text-danger"
            >
                ✕
            </button>
        </div>

        {{-- BODY (scrollable) --}}
        <div class="min-h-0 flex-1 overflow-y-auto p-6">

            {{-- ================= DETAIL ================= --}}
            @if ($modalType === 'detail')
                <div class="space-y-4">
                    {{-- Ringkasan Profil --}}
                    <div class="flex items-center gap-3.5 rounded-xl border border-line bg-cream/50 p-3.5">
                        <div class="grid size-13 shrink-0 place-items-center rounded-full bg-brand-50 text-lg font-bold text-brand-500 ring-1 ring-brand-500/20">
                            {{ strtoupper(substr($selectedUser->name ?? 'U', 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="truncate text-sm font-bold text-ink-900">
                                    {{ $selectedUser->name ?: '-' }}
                                </h3>

                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $selectedUser->verified ? 'bg-mint/15 text-mint' : 'bg-warn/15 text-warn' }}">
                                    {{ $selectedUser->verified ? 'Verified' : 'Belum Verified' }}
                                </span>
                            </div>

                            <p class="mt-0.5 truncate text-xs text-muted">
                                {{ $selectedUser->slug ?: '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Nama Toko & Slug --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">Nama Toko</p>
                            <p class="mt-1 wrap-break-word text-sm font-semibold text-ink-900">
                                {{ $selectedUser->name ?: '-' }}
                            </p>
                        </div>

                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">Slug</p>
                            <p class="mt-1 wrap-break-word text-sm font-semibold text-ink-900">
                                {{ $selectedUser->slug ?: '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                        <p class="text-[11px] font-bold text-muted">Deskripsi</p>
                        <p class="mt-1 whitespace-pre-line wrap-break-word text-sm text-ink-900">
                            {{ $selectedUser->description ?: '-' }}
                        </p>
                    </div>

                    {{-- No. Telepon & WhatsApp --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">No. Telepon</p>
                            <p class="mt-1 wrap-break-word text-sm font-semibold text-ink-900">
                                {{ $selectedUser->phone ?: '-' }}
                            </p>
                        </div>

                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">WhatsApp</p>
                            <p class="mt-1 wrap-break-word text-sm font-semibold text-ink-900">
                                {{ $selectedUser->whatshapp ?: '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                        <p class="text-[11px] font-bold text-muted">Alamat</p>
                        <p class="mt-1 whitespace-pre-line wrap-break-word text-sm text-ink-900">
                            {{ $selectedUser->address ?: '-' }}
                        </p>
                    </div>

                    {{-- Kecamatan / Kota / Provinsi --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-3">
                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">Kecamatan</p>
                            <p class="mt-1 wrap-break-word text-sm font-semibold text-ink-900">
                                {{ $selectedUser->district ?: '-' }}
                            </p>
                        </div>

                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">Kota / Kabupaten</p>
                            <p class="mt-1 wrap-break-word text-sm font-semibold text-ink-900">
                                {{ $selectedUser->city ?: '-' }}
                            </p>
                        </div>

                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5 sm:col-span-2 lg:col-span-1">
                            <p class="text-[11px] font-bold text-muted">Provinsi</p>
                            <p class="mt-1 wrap-break-word text-sm font-semibold text-ink-900">
                                {{ $selectedUser->province ?: '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-3">
                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">Status Verifikasi User</p>
                            <p class="mt-1 wrap-break-word text-sm font-semibold text-ink-900">
                                {{ $selectedUser->verification_status_user ?: '-' }}
                            </p>
                        </div>

                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">Status User</p>
                            <p class="mt-1 wrap-break-word text-sm font-semibold text-ink-900">
                                {{ $selectedUser->status_user ?: '-' }}
                            </p>
                        </div>

                        <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5 sm:col-span-2 lg:col-span-1">
                            <p class="text-[11px] font-bold text-muted">Status Verified</p>
                            <p class="mt-1 text-sm font-semibold {{ $selectedUser->verified ? 'text-mint' : 'text-warn' }}">
                                {{ $selectedUser->verified ? 'Verified' : 'Belum Verified' }}
                            </p>
                        </div>
                    </div>

                    {{-- Info Akun --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
                        <div class="min-w-0 rounded-lg border border-line bg-cream/30 px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">Verifikasi Email</p>
                            <p class="mt-1 text-sm font-semibold {{ $selectedUser->email_verified_at ? 'text-mint' : 'text-warn' }}">
                                {{ $selectedUser->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}
                            </p>
                        </div>

                        <div class="min-w-0 rounded-lg border border-line bg-cream/30 px-3 py-2.5">
                            <p class="text-[11px] font-bold text-muted">Tanggal Bergabung</p>
                            <p class="mt-1 text-sm font-semibold text-ink-900">
                                {{ $selectedUser->created_at?->format('d M Y') ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

            {{-- ================= EDIT ================= --}}
            @elseif ($modalType === 'edit')
                <form wire:submit="update" class="space-y-4">
                    {{-- Nama Toko & Slug --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
                        <div class="min-w-0">
                            <label for="name" class="mb-1.5 block text-xs font-bold text-ink-900">
                                Nama Toko
                            </label>
                            <input
                                id="name"
                                type="text"
                                wire:model="name"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                            @error('name')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="min-w-0">
                            <label for="slug" class="mb-1.5 block text-xs font-bold text-ink-900">
                                Slug
                            </label>
                            <input
                                id="slug"
                                type="text"
                                wire:model="slug"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                            @error('slug')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="min-w-0">
                        <label for="description" class="mb-1.5 block text-xs font-bold text-ink-900">
                            Deskripsi
                        </label>
                        <textarea
                            id="description"
                            rows="3"
                            wire:model="description"
                            class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                        ></textarea>
                        @error('description')
                            <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Phone & WA --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
                        <div class="min-w-0">
                            <label for="phone" class="mb-1.5 block text-xs font-bold text-ink-900">
                                No. Telepon
                            </label>
                            <input
                                id="phone"
                                type="text"
                                wire:model="phone"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                            @error('phone')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="min-w-0">
                            <label for="whatsapp" class="mb-1.5 block text-xs font-bold text-ink-900">
                                WhatsApp
                            </label>
                            <input
                                id="whatsapp"
                                type="text"
                                wire:model="whatsapp"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                            @error('whatsapp')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="min-w-0">
                        <label for="address" class="mb-1.5 block text-xs font-bold text-ink-900">
                            Alamat
                        </label>
                        <textarea
                            id="address"
                            rows="2"
                            wire:model="address"
                            class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                        ></textarea>
                        @error('address')
                            <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Wilayah --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-3">
                        <div class="min-w-0">
                            <label for="district" class="mb-1.5 block text-xs font-bold text-ink-900">
                                Kecamatan
                            </label>
                            <input
                                id="district"
                                type="text"
                                wire:model="district"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                            @error('district')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="min-w-0">
                            <label for="city" class="mb-1.5 block text-xs font-bold text-ink-900">
                                Kota / Kabupaten
                            </label>
                            <input
                                id="city"
                                type="text"
                                wire:model="city"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                            @error('city')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="min-w-0 sm:col-span-2 lg:col-span-1">
                            <label for="province" class="mb-1.5 block text-xs font-bold text-ink-900">
                                Provinsi
                            </label>
                            <input
                                id="province"
                                type="text"
                                wire:model="province"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                            @error('province')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-3">
                        <div class="min-w-0 sm:col-span-2 lg:col-span-1">
                            <label for="verification_status" class="mb-1.5 block text-xs font-bold text-ink-900">
                                Status Verified
                            </label>
                            <select
                                id="verification_status"
                                wire:model="verification_status"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                                <option value="">Pilih Status</option>
                                <option value="verified">Verified</option>
                                <option value="pending">Pending</option>
                                <option value="rejected">Rejected</option>
                            </select>
                            @error('verification_status')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="min-w-0 sm:col-span-2 lg:col-span-1">
                            <label for="status" class="mb-1.5 block text-xs font-bold text-ink-900">
                                Status User
                            </label>
                            <select
                                id="status"
                                wire:model="status"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                                <option value="">Pilih Status</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Tidak Aktif</option>
                                <option value="suspended">Suspend</option>
                            </select>
                            @error('status')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="min-w-0 sm:col-span-2 lg:col-span-1">
                            <label for="verified_at" class="mb-1.5 block text-xs font-bold text-ink-900">
                                Waktu Verifikasi
                            </label>
                            <input
                                id="verified_at"
                                type="datetime-local"
                                wire:model="verified_at"
                                class="w-full max-w-full rounded-lg border border-line bg-white px-3 py-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 sm:py-2.5"
                            >
                            @error('verified_at')
                                <span class="mt-1 block wrap-break-word text-xs text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol aksi (sticky di bawah body) --}}
                    <div class="sticky bottom-0 flex flex-col-reverse gap-2 border-t border-line bg-white pt-3 sm:flex-row sm:justify-end sm:pt-4">
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="w-full rounded-lg border border-line px-4 py-2 text-xs font-semibold text-muted hover:bg-cream sm:w-auto"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="update"
                            class="w-full rounded-lg bg-brand-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50 sm:w-auto"
                        >
                            <span wire:loading.remove wire:target="update">Simpan Perubahan</span>
                            <span wire:loading wire:target="update">Menyimpan...</span>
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
                        <strong class="text-ink-900">{{ $selectedUser->name }}</strong>.
                        Pengguna tidak dapat menggunakan akun selama statusnya dinonaktifkan.
                    </p>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        wire:click="closeModal"
                        class="w-full rounded-lg border border-line px-4 py-2 text-xs font-semibold text-muted hover:bg-cream sm:w-auto"
                    >
                        Batal
                    </button>

                    <button
                        type="button"
                        wire:click="suspendUser"
                        wire:loading.attr="disabled"
                        wire:target="suspendUser"
                        class="w-full rounded-lg bg-warn px-4 py-2 text-xs font-semibold text-white transition hover:bg-warn/90 disabled:opacity-50 sm:w-auto"
                    >
                        <span wire:loading.remove wire:target="suspendUser">Ya, Suspend</span>
                        <span wire:loading wire:target="suspendUser">Memproses...</span>
                    </button>
                </div>
            @endif

        </div>

        {{-- FOOTER KHUSUS DETAIL (selalu terlihat) --}}
        @if ($modalType === 'detail')
            <div class="flex shrink-0 justify-end border-t border-line px-6 py-4">
                <button
                    type="button"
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
