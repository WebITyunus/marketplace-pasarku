<?php

use App\Models\categories as Categories;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    // ================= MODAL =================
    public $showModal = false;
    public $modalType = null;
    public $selectedKategori = null;

    // ================= SEARCH =================
    public $cariname = '';

    // ================= FORM =================
    public $name = '';
    public $slug = '';
    public $description = '';
    public $parent_id = '';
    public $is_active = 1;

    // ================= TOKO LOGIN =================
    private function toko()
    {
        $toko = Auth::user()?->usertoko;

        if (!$toko) {
            abort(404);
        }

        return $toko;
    }

    // ================= BUKA MODAL =================
    public function openmodal($type, $id = null)
    {
        $this->resetValidation();

        $this->modalType = $type;
        $this->showModal = true;
        $this->selectedKategori = null;

        if (in_array($type, ['edit', 'detail', 'hapus'])) {

            $this->selectedKategori = Categories::query()
                ->where('store_id', $this->toko()->id)
                ->whereNotNull('parent_id')
                ->findOrFail($id);

            if (in_array($type, ['edit', 'detail'])) {
                $this->name        = $this->selectedKategori->name;
                $this->slug        = $this->selectedKategori->slug;
                $this->description = $this->selectedKategori->description;
                $this->parent_id   = $this->selectedKategori->parent_id;
                $this->is_active   = (int) $this->selectedKategori->is_active;
            }
        } else {
            $this->reset([
                'name',
                'slug',
                'description',
                'parent_id',
            ]);

            $this->is_active = 1;
        }
    }

    // ================= TUTUP MODAL =================
    public function closeModal()
    {
        $this->showModal = false;
        $this->modalType = null;
        $this->selectedKategori = null;

        $this->reset([
            'name',
            'slug',
            'description',
            'parent_id',
            'is_active',
        ]);

        $this->is_active = 1;

        $this->resetValidation();
    }

    // ================= VALIDASI =================
    private function rulesKategori($id = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')->ignore($id),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'parent_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where(function ($query) {
                        $query->whereNull('parent_id')
                            ->where('is_active', 1);
                    }),
            ],

            'is_active' => [
                'required',
                'integer',
                'in:0,1',
            ],
        ];
    }

    // ================= TAMBAH =================
    public function simpan()
    {
        $validate = $this->validate(
            $this->rulesKategori()
        );

        try {
            Categories::create([
                ...$validate,
                'store_id' => $this->toko()->id,
            ]);

            session()->flash(
                'success',
                'Subkategori berhasil ditambahkan.'
            );

        } catch (\Throwable $th) {
            session()->flash(
                'error',
                'Gagal menambahkan subkategori.'
            );
        }

        $this->closeModal();
        $this->resetPage();
    }

    // ================= UPDATE =================
    public function update()
    {
        $kategori = Categories::query()
            ->where('store_id', $this->toko()->id)
            ->whereNotNull('parent_id')
            ->findOrFail($this->selectedKategori);

        $validate = $this->validate(
            $this->rulesKategori($kategori->id)
        );

        $kategori->update($validate);

        session()->flash(
            'success',
            'Subkategori berhasil diperbarui.'
        );

        $this->closeModal();
    }

    // ================= HAPUS =================
    public function hapus()
    {
        $kategori = Categories::query()
            ->where('store_id', $this->toko()->id)
            ->whereNotNull('parent_id')
            ->findOrFail($this->selectedKategori);

        try {
            $kategori->delete();

            session()->flash(
                'success',
                'Subkategori berhasil dihapus.'
            );

        } catch (\Throwable $th) {
            session()->flash(
                'error',
                'Subkategori tidak dapat dihapus. Mungkin masih digunakan oleh listing.'
            );
        }

        $this->closeModal();
    }

    // ================= RESET PAGINATION =================
    public function updatedCariname()
    {
        $this->resetPage();
    }

    // ================= RENDER =================
    public function render()
    {
        $toko = $this->toko();

        // Mengambil kategori utama dari Admin
        $kategoriUtama = Categories::query()
            ->whereNull('parent_id')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        // Mengambil subkategori milik toko login
        $data = Categories::query()
            ->where('store_id', $toko->id)
            ->whereNotNull('parent_id')
            ->with('parent');

        if ($this->cariname) {
            $data->where(function ($query) {
                $query->where('name', 'like', '%' . $this->cariname . '%')
                    ->orWhere('description', 'like', '%' . $this->cariname . '%');
            });
        }

        $semuakategori = Categories::query()
        ->where('store_id', $toko->id)
        ->whereNotNull('parent_id')
        ->with('parent')
        ->withCount('listings')
        ->when($this->cariname, function ($query) {
        $query->where(function ($q) {
            $q->where('name', 'like', '%' . $this->cariname . '%')
                ->orWhere('description', 'like', '%' . $this->cariname . '%');
        });
    })
    ->latest()
    ->paginate(10);

        $totaldatapagination = Categories::where('store_id',Auth::user()->usertoko->id)->count();

        $totalkategori = Categories::query()
            ->where('store_id', $toko->id)
            ->whereNotNull('parent_id')
            ->count();

        return $this->view([
            'semuakategori' => $semuakategori,
            'kategoriUtama' => $kategoriUtama,
            'totalkategori' => $totalkategori,
            'totaldatapagination' => $totaldatapagination,
        ])->layout('layouts.user');
    }
};
?>


<div>
    {{-- The best way to take care of the future is to take care of the present moment. - Thich Nhat Hanh --}}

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
                    <span class="font-semibold text-ink-900">Kategori</span>
                </div>

                <div class="ml-auto hidden md:block">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input wire:model.live.debounce.300ms="cariname" type="text" placeholder="Cari kategori…"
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

            {{-- ===================== FLASH ALERT ===================== --}}
            @if (session()->has('success'))
                <div class="mb-4 flex items-start gap-3 rounded-xl border border-mint/30 bg-mint/5 p-3.5 text-[13px]">
                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-mint text-[10px] font-bold text-white">✓</span>
                    <span class="text-ink-800">{{ session('success') }}</span>
                </div>
            @endif
            @if (session()->has('error'))
                <div class="mb-4 flex items-start gap-3 rounded-xl border border-danger/30 bg-danger/5 p-3.5 text-[13px]">
                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-danger text-[10px] font-bold text-white">!</span>
                    <span class="text-ink-800">{{ session('error') }}</span>
                </div>
            @endif

            {{-- heading --}}
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Kategori</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Kelola struktur kategori utama dan sub-kategori produk.</p>
                </div>
                <button wire:click="openmodal('tambah')" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-[13px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
                    <span class="text-base leading-none">+</span> Tambah Kategori
                </button>
            </div>

            {{-- ===================== SUMMARY CARDS ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Kategori</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">{{ $totaldatapagination }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">🏷️</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Kategori Utama</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-mint">{{ $totalkategori }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">📁</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Subkategori</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-info">
                                {{ $semuakategori->sum(fn($c) => $c->children->count()) }}
                            </div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-[#EEF2FF] text-base text-info">📂</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Tidak Aktif</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-muted">
                                {{ $semuakategori->where('is_active', 0)->count() }}
                            </div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-muted/10 text-base text-muted">👁️‍🗨️</span>
                    </div>
                </div>
            </div>

            {{-- ===================== TOOLBAR ===================== --}}
            <div class="mb-4 rounded-2xl border border-line bg-white p-3 sm:p-4">
                <div class="flex flex-wrap items-center gap-3">
                    {{-- search --}}
                    <div class="relative min-w-0 flex-1">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input wire:model.live.debounce.300ms="cariname" type="text" placeholder="Cari kategori atau sub-kategori…"
                            class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                    </div>

                    {{-- sort --}}
                    <select class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                        <option>Urutan Default</option>
                        <option>Nama A–Z</option>
                        <option>Produk Terbanyak</option>
                        <option>Terbaru</option>
                    </select>
                </div>
            </div>

            {{-- ===================== GRID PARENT CATEGORIES ===================== --}}

{{-- ===================== GRID SUBKATEGORI SELLER ===================== --}}
<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">

    @forelse ($semuakategori as $da)
        <div wire:key="kategori-{{ $da->id }}"
            class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.06)]">

            {{-- header --}}
            <div class="flex items-start gap-3 border-b border-line p-4">
                <div class="grid size-11 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-400 text-xl text-white shadow-[0_4px_14px_rgba(255,107,53,.3)]">
                    📱
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <h3 class="truncate text-[15px] font-bold text-ink-900">
                            {{ $da->name }}
                        </h3>

                        <span class="rounded-full bg-info/10 px-1.5 py-0.5 text-[9px] font-bold text-info">
                            SUBKATEGORI
                        </span>

                        @if (! $da->is_active)
                            <span class="rounded-full bg-muted/10 px-1.5 py-0.5 text-[9px] font-bold text-muted">
                                NONAKTIF
                            </span>
                        @endif
                    </div>

                    <div class="mt-0.5 truncate font-mono text-[11px] text-muted">
                        {{ $da->slug }}
                    </div>

                    <div class="mt-2 flex items-center gap-1 text-[11px] text-muted">
                        <span>↳</span>
                        <span>Kategori utama:</span>
                        <span class="truncate font-semibold text-ink-900">
                            {{ $da->parent?->name ?? 'Tidak diketahui' }}
                        </span>
                    </div>
                </div>

                {{-- actions --}}
                <div class="flex shrink-0 items-center gap-1">
                    <button
                        wire:click="openmodal('detail', {{ $da->id }})"
                        class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500"
                        title="Detail">
                        👁️
                    </button>

                    <button
                        wire:click="openmodal('edit', {{ $da->id }})"
                        class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500"
                        title="Edit">
                        ✏️
                    </button>

                    <button
                        wire:click="openmodal('hapus', {{ $da->id }})"
                        class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-danger hover:text-danger"
                        title="Hapus">
                        🗑
                    </button>
                </div>
            </div>

            {{-- stats --}}
            <div class="grid grid-cols-2 divide-x divide-line border-b border-line bg-cream/30">
                <div class="px-3 py-2.5 text-center">
                    <div class="text-base font-extrabold text-ink-900">
                        {{ $da->listings_count ?? 0 }}
                    </div>
                    <div class="text-[10.5px] text-muted">Listing</div>
                </div>

                <div class="px-3 py-2.5 text-center">
                    <div class="text-base font-extrabold {{ $da->is_active ? 'text-mint' : 'text-muted' }}">
                        {{ $da->is_active ? 'Aktif' : 'Nonaktif' }}
                    </div>
                    <div class="text-[10.5px] text-muted">Status</div>
                </div>
            </div>

            {{-- description --}}
            <div class="min-h-20 p-4">
                <div class="mb-1 text-[11px] font-bold uppercase tracking-wider text-muted">
                    Deskripsi
                </div>

                <p class="line-clamp-2 text-[12.5px] leading-relaxed text-muted">
                    {{ $da->description ?: 'Belum ada deskripsi subkategori.' }}
                </p>
            </div>

            {{-- footer --}}
            <div class="flex items-center justify-between border-t border-line bg-cream/30 px-3 py-2.5">
                <span class="text-[10.5px] text-muted">
                    Dibuat {{ $da->created_at?->format('d M Y') }}
                </span>

                <span class="text-[11px] font-semibold text-brand-500">
                    Subkategori Toko
                </span>
            </div>
        </div>

    @empty
        <div class="col-span-full rounded-2xl border border-dashed border-line bg-white py-16 text-center">
            <div class="mb-3 text-5xl">🗂️</div>

            <h3 class="text-lg font-bold text-ink-900">
                Belum ada subkategori
            </h3>

            <p class="mt-1 text-sm text-muted">
                Buat subkategori pertamamu untuk mengelompokkan listing toko.
            </p>

            <button
                wire:click="openmodal('tambah')"
                class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-4 py-2 text-[12.5px] font-semibold text-white transition hover:bg-brand-600">
                + Tambah Subkategori
            </button>
        </div>
    @endforelse

</div>


            {{-- pagination --}}
            @if ($semuakategori->hasPages())
                <div class="mt-4">
                    {{ $semuakategori->links() }}
                </div>
            @endif

            {{-- info --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Info:</strong> Kategori yang dinonaktifkan otomatis disembunyikan dari halaman jual-beli.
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

    </div>

    {{-- ===================== MODAL ===================== --}}
    @if ($showModal)
        <div
            class="fixed inset-0 z-[100] flex items-center justify-center bg-ink-900/50 p-4 backdrop-blur-sm"
            wire:click.self="closeModal"
            x-data
            @keydown.escape.window="$wire.closeModal()"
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

                    <button type="button" wire:click="closeModal" aria-label="Tutup"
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

                            {{-- kategori utama --}}
<div>
    <label for="add-parent" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
        Kategori Utama <span class="text-danger">*</span>
    </label>

    <select
        id="add-parent"
        wire:model="parent_id"
        class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('parent_id') border-danger @enderror"
    >
        <option value="">Pilih Kategori Utama</option>

        @foreach ($kategoriUtama as $kategori)
            <option value="{{ $kategori->id }}">
                {{ $kategori->name }}
            </option>
        @endforeach
    </select>

    @error('parent_id')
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
                                    wire:click="closeModal"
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

                            {{-- kategori utama --}}
<div>
    <label for="edit-parent" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
        Kategori Utama <span class="text-danger">*</span>
    </label>

    <select
        id="edit-parent"
        wire:model="parent_id"
        class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('parent_id') border-danger @enderror"
    >
        <option value="">Pilih Kategori Utama</option>

        @foreach ($kategoriUtama as $kategori)
            <option value="{{ $kategori->id }}">
                {{ $kategori->name }}
            </option>
        @endforeach
    </select>

    @error('parent_id')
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

                            {{-- deskripsi --}}
                            <div>
                                <label for="add-description" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Deskripsi
                                </label>
                                <textarea
                                    id="add-description"
                                    rows="3"
                                    wire:model="description"
                                    placeholder="Deskripsi singkat kategori…"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13px] leading-relaxed placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('description') border-danger @enderror"
                                ></textarea>
                                @error('description')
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
                                    wire:click="closeModal"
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
                                    wire:click="closeModal"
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
