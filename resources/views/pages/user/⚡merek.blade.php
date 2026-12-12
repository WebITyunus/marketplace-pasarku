<?php

use Livewire\Component;
use App\Models\brands;
use App\Models\Listing;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

new class extends Component
{
    //

        use WithPagination;

    // untuk pencarian
    public $search;

    // untuk modal
    public $showModal   = false;
    public $modalType   = null;  // tambah | edit | hapus | detail
    public $selectedUser = null;

    // untuk edit dan detail
    public $name;
    public $slug;
    public $is_active=1;

public function openmodal($type, $userId = null)
{
    $this->modalType = $type;
    $this->selectedUser = null;

    if (in_array($type, ['edit', 'detail', 'hapus'])) {
        $data = brands::findOrFail($userId);

        $this->selectedUser = $data;

        if ($type === 'edit') {
            $this->name = $data->name;
            $this->slug = $data->slug;
            $this->is_active = $data->is_active;
        }
    }

    $this->showModal = true;
}
    public function closemodal(){
        $this->showModal= false;
        $this->modalType = null;
        $this->selectedUser = null;

        $this->reset();
    }

    public function simpan(){
    $storeId=Auth::user()->usertoko->id;
    brands::create([
    'store_id'=>$storeId,
    'name'=> $this->name,
    'slug'=> $this->slug,
    'is_active'=> $this->is_active,
    ]);

    $this->showModal = false;
    }

    public function update(){
    $data = brands::findOrFail($this->selectedUser->id);
    $data->update([
    'name'=>$this->name,
    'slug'=>$this->slug,
    'is_active'=>$this->is_active,
    ]);
    $this->reset();
    $this->showModal = false;
    }

    public function hapus(){
        $data = brands::findOrFail($this->selectedUser->id);
        $data->delete();
        $this->showModal = false;
    }

   public function updatingSearch()
{
    $this->resetPage();
}
 public function render()
{
    $storeId = Auth::user()->usertoko->id;

    // Daftar merek milik toko
$data = brands::query()
    ->where('store_id', $storeId)
    ->withCount(['listings' => function ($query) use ($storeId) {
        $query->where('store_id', $storeId);
    }]);

if ($this->search) {
    $data->where('name', 'like', '%' . $this->search . '%');
}

$brands = $data->paginate(10);

    // Jumlah seluruh merek milik toko
    $jumlahbrands = brands::where('store_id', $storeId)->count();

    // Jumlah merek unik yang benar-benar digunakan oleh produk
    $totalmerekygdigunakan = Listing::query()
        ->where('store_id', $storeId)
        ->whereNotNull('brand_id')
        ->distinct()
        ->count('brand_id');

    return $this->view([
        'brands' => $brands,
        'jumlahbrands' => $jumlahbrands,
        'totalmerekygdigunakan' => $totalmerekygdigunakan,
    ])->layout('layouts.user');
}

};
?>

<div>
    {{-- Life is available only in the present moment. - Thich Nhat Hanh --}}

     {{-- ===================== OVERLAY (MOBILE) ===================== --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden"></div>

    {{-- ===================== SIDEBAR ===================== --}}
  @include('asidebar-seller')

    {{-- ===================== MAIN WRAPPER ===================== --}}
    <div class="lg:pl-64">

        {{-- ===================== TOPBAR ===================== --}}
        <header class="sticky top-0 z-30 border-b border-line bg-cream/90 backdrop-blur-lg">
            <div class="flex h-14 items-center gap-3 px-4 sm:px-6">
                <button onclick="openSidebar()" class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm lg:hidden" aria-label="Menu">☰</button>

                <div class="hidden items-center gap-2 text-[13px] text-muted sm:flex">
                    <span>Admin</span>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Merek</span>
                </div>

                <div class="ml-auto hidden md:block">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" placeholder="Cari merek…"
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
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Merek</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Kelola merek/brand produk yang terdaftar di marketplace.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                        📥 Import
                    </button>
                    <button wire:click="openmodal('tambah')" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-[13px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
                        <span class="text-base leading-none">+</span> Tambah Merek
                    </button>
                </div>
            </div>

            {{-- ===================== SUMMARY CARDS ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Merek</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">{{ $jumlahbrands }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">™️</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Merek Aktif</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-mint">118</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">✓</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Merek Unggulan</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-warn">18</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-warn/10 text-base text-warn">⭐</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Tidak Aktif</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-muted">6</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-muted/10 text-base text-muted">👁️‍🗨️</span>
                    </div>
                </div>
            </div>

            {{-- ===================== TOOLBAR ===================== --}}
            <div class="mb-4 rounded-2xl border border-line bg-white p-3 sm:p-4">
                <div class="flex flex-wrap items-center gap-3">

                    <div class="relative min-w-0 flex-1">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input  wire:model.live.debounce.300ms="search" type="text" id="brandSearch" placeholder="Cari nama merek atau slug…"
                            class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                    </div>

                    <div class="flex items-center gap-1 rounded-lg bg-cream p-1">
                        <button data-tab="all" class="brandTab rounded-md bg-white px-3 py-1.5 text-[12px] font-semibold text-brand-600 shadow-sm transition">Semua</button>
                        <button data-tab="active" class="brandTab rounded-md px-3 py-1.5 text-[12px] font-semibold text-muted transition hover:text-ink-900">Aktif</button>
                        <button data-tab="inactive" class="brandTab rounded-md px-3 py-1.5 text-[12px] font-semibold text-muted transition hover:text-ink-900">Nonaktif</button>
                    </div>

                    <select class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                        <option>Urutan Default</option>
                        <option>Nama A–Z</option>
                        <option>Produk Terbanyak</option>
                        <option>Terbaru</option>
                    </select>
                </div>
            </div>

            {{-- ===================== GRID BRANDS ===================== --}}
            <div id="brandGrid" class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">

                @foreach ($brands as $brand )
                                {{-- BRAND 1: Apple (featured) --}}
                <div class="brandCard group relative overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.06)]" data-type="active" data-featured="true">
                    <div class="absolute left-3 top-3 z-10 rounded-full bg-warn px-2 py-0.5 text-[9px] font-bold text-white shadow-sm">⭐ UNGGULAN</div>
                    <div class="flex items-center justify-center border-b border-line bg-gradient-to-br from-ink-900 to-ink-800 py-7">
                        <div class="grid size-16 place-items-center rounded-2xl bg-white/10 text-3xl backdrop-blur">🍎</div>
                    </div>
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="truncate text-[14px] font-bold">{{ $brand->name }}</h3>
                                <div class="mt-0.5 truncate font-mono text-[11px] text-muted">{{ $brand->slug }}</div>
                            </div>
                            @if ($brand->is_active == '1')
                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10px] font-bold text-mint">
                                <span class="size-1.5 rounded-full bg-mint"></span> Aktif
                            </span>
                            @elseif ($brand->is_active == '0')
                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-danger/10 px-2 py-0.5 text-[10px] font-bold text-danger">
                                <span class="size-1.5 rounded-full bg-danger"></span> Tidak Aktif
                            </span>
                            @endif

                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-line pt-3">
                              <div>
        <div class="text-[11px] text-muted">Produk</div>
        <div class="text-base font-extrabold text-ink-900">
            {{ $brand->listings_count }}
        </div>
    </div>
                            <div class="flex items-center gap-1">
                                <button wire:click="openmodal('edit',{{ $brand->id }})" class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Edit">✏️</button>
                                <button wire:click="openmodal('hapus',{{ $brand->id }})" class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-danger hover:text-danger" title="Hapus">🗑</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach



            </div>

            {{-- ===================== EMPTY STATE ===================== --}}
            <div id="brandEmpty" class="hidden rounded-2xl border border-dashed border-line bg-white py-16 text-center">
                <div class="mb-3 text-5xl">🔍</div>
                <h3 class="text-lg font-bold">Merek tidak ditemukan</h3>
                <p class="mt-1 text-sm text-muted">Coba ubah kata kunci atau filter kamu.</p>
            </div>

            {{-- ===================== INFO ===================== --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Info:</strong> Merek yang dinonaktifkan tetap tampil di halaman jual-beli, tapi tidak muncul di filter merek. Gunakan ikon ⭐ untuk menandai merek sebagai <em>unggulan</em>.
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
    @if ($showModal)
        <div
            class="fixed inset-0 z-[100] flex items-center justify-center bg-ink-900/50 p-4 backdrop-blur-sm"
            wire:click.self="closemodal"
            x-data
            @keydown.escape.window="$wire.closemodal()"
        >
            <div class="flex max-h-[calc(100dvh-2rem)] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-2xl">

                {{-- HEADER --}}
                <div class="flex shrink-0 items-start justify-between gap-3 border-b border-line px-5 py-4 sm:px-6">
                    <div class="flex items-start gap-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-xl
                            @if ($modalType === 'hapus') bg-danger/10 text-danger
                            @elseif ($modalType === 'detail') bg-info/10 text-info
                            @elseif ($modalType === 'edit') bg-brand-50 text-brand-500
                            @else bg-mint/10 text-mint
                            @endif
                            text-base">
                            @if ($modalType === 'hapus') 🗑
                            @elseif ($modalType === 'detail') 👁️
                            @elseif ($modalType === 'edit') ✏️
                            @else ➕
                            @endif
                        </div>
                        <div>
                            <h2 class="text-[15px] font-bold text-ink-900">
                                @if ($modalType === 'edit') Edit Kategori
                                @elseif ($modalType === 'hapus') Hapus Kategori
                                @elseif ($modalType === 'detail') Detail Kategori
                                @else Tambah Kategori
                                @endif
                            </h2>
                            <p class="mt-0.5 text-[12px] text-muted">
                                @if ($modalType === 'hapus') Aksi ini tidak dapat dibatalkan.
                                @elseif ($modalType === 'detail') Informasi lengkap kategori.
                                @else Kelola data kategori Pasarku.
                                @endif
                            </p>
                        </div>
                    </div>

                    <button type="button" wire:click="closemodal" aria-label="Tutup"
                        class="grid size-8 place-items-center rounded-lg text-muted transition hover:bg-cream hover:text-danger">
                        ✕
                    </button>
                </div>

                {{-- BODY --}}
                <div class="min-h-0 flex-1 overflow-y-auto p-5 sm:p-6">

                    {{-- ============ DETAIL ============ --}}
                    @if ($modalType === 'detail')
                        <div class="space-y-4">
                            {{-- ringkasan --}}
                            <div class="flex items-center gap-3.5 rounded-xl border border-line bg-cream/50 p-3.5">
                                <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-400 text-lg font-bold text-white shadow-sm">
                                    {{ strtoupper(substr($selectedUser->name ?? 'K', 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="truncate text-sm font-bold text-ink-900">{{ $selectedUser->name ?: '-' }}</h3>
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10.5px] font-semibold {{ $selectedUser->is_active ? 'bg-mint/15 text-mint' : 'bg-muted/15 text-muted' }}">
                                            {{ $selectedUser->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 truncate font-mono text-[11px] text-muted">{{ $selectedUser->slug ?: '-' }}</p>
                                </div>
                            </div>

                            {{-- slug --}}
                            <div class="rounded-lg border border-line bg-white px-3 py-2.5">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Slug</p>
                                <p class="mt-1 break-words font-mono text-[12.5px] font-semibold text-ink-900">{{ $selectedUser->slug ?: '-' }}</p>
                            </div>

                            {{-- deskripsi --}}
                            <div class="rounded-lg border border-line bg-white px-3 py-2.5">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Deskripsi</p>
                                <p class="mt-1 whitespace-pre-line break-words text-[13px] text-ink-900">{{ $selectedUser->description ?: '-' }}</p>
                            </div>

                            {{-- meta --}}
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="rounded-lg border border-line bg-cream/30 px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Status</p>
                                    <p class="mt-1 text-[13px] font-semibold {{ $selectedUser->is_active ? 'text-mint' : 'text-muted' }}">
                                        {{ $selectedUser->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </p>
                                </div>
                                <div class="rounded-lg border border-line bg-cream/30 px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Dibuat</p>
                                    <p class="mt-1 text-[13px] font-semibold text-ink-900">
                                        {{ $selectedUser->created_at?->format('d M Y') ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                    {{-- ============ EDIT ============ --}}
                    @elseif ($modalType === 'edit')
                        <form wire:submit="update" class="space-y-4">

                            {{-- name --}}
                            <div>
                                <label for="edit-name" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Nama Kategori <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="edit-name"
                                    type="text"
                                    wire:model="name"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('name') border-danger @enderror"
                                >
                                @error('name')
                                    <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- slug --}}
                            <div>
                                <label for="edit-slug" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Slug <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="edit-slug"
                                    type="text"
                                    wire:model="slug"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 font-mono text-[12.5px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('slug') border-danger @enderror"
                                >
                                @error('slug')
                                    <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- deskripsi --}}
                            <div>
                                <label for="edit-description" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Deskripsi
                                </label>
                                <textarea
                                    id="edit-description"
                                    rows="3"
                                    wire:model="description"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13px] leading-relaxed outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('description') border-danger @enderror"
                                ></textarea>
                                @error('description')
                                    <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- status --}}
                            <div>
                                <label for="edit-status" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Status
                                </label>
                                <select
                                    id="edit-status"
                                    wire:model="is_active"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('is_active') border-danger @enderror"
                                >
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                                @error('is_active')
                                    <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- actions --}}
                            <div class="flex flex-col-reverse gap-2 border-t border-line pt-4 sm:flex-row sm:justify-end">
                                <button
                                    type="button"
                                    wire:click="closemodal"
                                    class="rounded-lg border border-line px-4 py-2.5 text-[12.5px] font-semibold text-muted transition hover:bg-cream sm:w-auto"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    wire:target="update"
                                    class="rounded-lg bg-brand-500 px-4 py-2.5 text-[12.5px] font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50 sm:w-auto"
                                >
                                    <span wire:loading.remove wire:target="update">Simpan Perubahan</span>
                                    <span wire:loading wire:target="update">Menyimpan...</span>
                                </button>
                            </div>
                        </form>

                    {{-- ============ TAMBAH ============ --}}
                    @elseif ($modalType === 'tambah')
                        <form wire:submit="simpan" class="space-y-4">

                            {{-- name --}}
                            <div>
                                <label for="add-name" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Nama Kategori <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="add-name"
                                    type="text"
                                    wire:model="name"
                                    placeholder="Contoh: Elektronik"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('name') border-danger @enderror"
                                >
                                @error('name')
                                    <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- slug --}}
                            <div>
                                <label for="add-slug" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Slug <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="add-slug"
                                    type="text"
                                    wire:model="slug"
                                    placeholder="elektronik"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 font-mono text-[12.5px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('slug') border-danger @enderror"
                                >
                                @error('slug')
                                    <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                            {{-- status --}}
                            <div>
                                <label for="add-status" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Status
                                </label>
                                <select
                                    id="add-status"
                                    wire:model="is_active"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('is_active') border-danger @enderror"
                                >
                                <option value="">pilih</option>
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                                @error('is_active')
                                    <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- actions --}}
                            <div class="flex flex-col-reverse gap-2 border-t border-line pt-4 sm:flex-row sm:justify-end">
                                <button
                                    type="button"
                                    wire:click="closemodal"
                                    class="rounded-lg border border-line px-4 py-2.5 text-[12.5px] font-semibold text-muted transition hover:bg-cream sm:w-auto"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    wire:target="simpan"
                                    class="rounded-lg bg-brand-500 px-4 py-2.5 text-[12.5px] font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50 sm:w-auto"
                                >
                                    <span wire:loading.remove wire:target="simpan">Simpan Kategori</span>
                                    <span wire:loading wire:target="simpan">Menyimpan...</span>
                                </button>
                            </div>
                        </form>

                    {{-- ============ HAPUS ============ --}}
                    @elseif ($modalType === 'hapus')
                        <div class="space-y-4">
                            {{-- warning --}}
                            <div class="rounded-xl border border-danger/30 bg-danger/5 p-3.5">
                                <div class="flex items-start gap-2.5">
                                    <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-danger text-[11px] font-bold text-white">!</span>
                                    <div>
                                        <div class="text-[13px] font-semibold text-danger">Konfirmasi Hapus</div>
                                        <p class="mt-0.5 text-[12px] text-ink-800/90">Data yang dihapus tidak dapat dikembalikan.</p>
                                    </div>
                                </div>
                            </div>

                            {{-- target --}}
                            <div class="rounded-xl border border-line bg-white p-3.5">
                                <div class="text-[11px] font-bold uppercase tracking-wide text-muted">Kategori yang akan dihapus</div>
                                <div class="mt-2 flex items-center gap-3">
                                    <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-sm font-bold text-white">
                                        {{ strtoupper(substr($selectedUser->name ?? 'K', 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="truncate text-[13px] font-bold text-ink-900">{{ $selectedUser->name }}</div>
                                        <div class="truncate font-mono text-[11px] text-muted">{{ $selectedUser->slug }}</div>
                                    </div>
                                </div>
                            </div>

                            {{-- actions --}}
                            <div class="flex flex-col-reverse gap-2 border-t border-line pt-4 sm:flex-row sm:justify-end">
                                <button
                                    type="button"
                                    wire:click="closemodal"
                                    class="rounded-lg border border-line px-4 py-2.5 text-[12.5px] font-semibold text-muted transition hover:bg-cream sm:w-auto"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    wire:click="hapus"
                                    wire:loading.attr="disabled"
                                    wire:target="hapus"
                                    class="rounded-lg bg-danger px-4 py-2.5 text-[12.5px] font-semibold text-white transition hover:bg-danger/90 disabled:opacity-50 sm:w-auto"
                                >
                                    <span wire:loading.remove wire:target="hapus">Ya, Hapus</span>
                                    <span wire:loading wire:target="hapus">Menghapus...</span>
                                </button>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    @endif

    </div>

</div>
