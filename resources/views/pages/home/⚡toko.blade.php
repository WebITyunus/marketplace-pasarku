<?php

use App\Models\categories;
use App\Models\Stores;
use App\Models\Listing;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;
    public Stores $toko;
    public $search = '';
    public $kategori;
    public $carikondisi=[];
    public $hargamin;
    public $hargamax;

    public $hargaaktifmin;
    public $hargaaktifmax;

    public function mount(string $slug): void
    {
        $this->toko = Stores::where('slug', $slug)->firstOrFail();
    }

    public function carikategori($id){
        if ($this->kategori == $id) {
            $this->kategori = '';
        }
        $this->kategori = $id ;
    }

    public function terapkanharga(){
$this->hargaaktifmin = $this->hargamin;
$this->hargaaktifmax = $this->hargamax;
    }

    public function resetkategori(){
        $this->kategori = '';
       $this->resetPage();
    }

public function resetfilter()
{
    $this->reset([
        'search',
        'kategori',
        'carikondisi',
        'hargamin',
        'hargamax',
        'hargaaktifmin',
        'hargaaktifmax',
    ]);

    $this->resetPage();
}

    public function render()
    {
        $datakategori = categories::select(['id', 'name'])
    ->where('store_id', $this->toko->id)
    ->get();
        $data = Listing::query()
            ->where('store_id', $this->toko->id)
            ->where('status', 'active');

        if ($this->search) {
            $data->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->kategori) {
            $data->where('category_id',$this->kategori);
        }

        if ($this->carikondisi) {
            $data->where('condition',$this->carikondisi);
        }

        if ($this->hargamin) {
            $data->where('price','>=',$this->hargaaktifmin);
        }

                if ($this->hargamax) {
            $data->where('price','<=',$this->hargaaktifmax);
        }

        $produk = $data->latest()->paginate(15);

        return $this->view([
            'produk' => $produk,
            'datakategori' => $datakategori,
        ])->layout('layouts.home');
    }
};
?>

<div>
    @push('style')
    <style>
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @endpush

    {{-- ===================== NAVBAR ===================== --}}
    <header class="sticky top-0 z-40 border-b border-line bg-cream/90 backdrop-blur-lg">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:gap-4 sm:px-6">

            <a href="/" class="flex shrink-0 items-center gap-2 text-xl font-extrabold tracking-tight">
                <span class="grid size-9 place-items-center rounded-[10px] bg-gradient-to-br from-brand-500 to-brand-400 text-base text-white shadow-[0_6px_18px_rgba(255,107,53,.35)]">🛒</span>
                <span class="hidden sm:inline">Pasarku</span>
            </a>

            <div class="hidden flex-1 md:block">
                <div class="relative max-w-xl">
                    <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="text" placeholder="Cari barang baru, bekas, atau masih layak pakai…"
                        class="w-full rounded-xl border border-line bg-white py-2.5 pl-11 pr-4 text-sm outline-none transition placeholder:text-muted/70 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                </div>
            </div>

            <div class="ml-auto flex items-center gap-2">
                <a href="#" class="hidden rounded-xl bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600 sm:inline-flex">
                    + Jual Barang
                </a>
                <button class="relative grid size-10 place-items-center rounded-xl border border-line bg-white text-lg transition hover:border-brand-500" aria-label="Chat">💬</button>
                <button class="relative grid size-10 place-items-center rounded-xl border border-line bg-white text-lg transition hover:border-brand-500" aria-label="Keranjang">
                    🛒
                    <span class="absolute -right-1 -top-1 grid size-5 place-items-center rounded-full bg-brand-500 text-[10px] font-bold text-white">3</span>
                </button>
                <button class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-ink-800 to-ink-900 text-xs font-bold text-white">RA</button>
            </div>
        </div>
    </header>

    {{-- ===================== HERO TOKO ===================== --}}
    <section class="relative pb-6">
{{-- Banner --}}
{{-- Banner --}}
<div class="relative h-48 overflow-hidden bg-linear-to-br from-brand-500 via-brand-400 to-[#e5e1df] sm:h-72 lg:h-80">
    @if ($toko->banner)
        <img
            src="{{ asset('storage/' . $toko->banner) }}"
            alt="Banner {{ $toko->name ?? 'toko' }}"
            class="h-full w-full object-cover object-center"
        >
        <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-ink-900/35 via-transparent to-transparent"></div>
    @else
        <div
            class="pointer-events-none absolute inset-0 opacity-20"
            style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"
        ></div>
    @endif
</div>

        {{-- Card Info Toko (Menumpuk di atas Banner) --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="relative -mt-16 rounded-2xl border border-line bg-white p-5 shadow-[0_8px_30px_rgba(20,20,43,.06)] sm:-mt-20 sm:p-6 lg:p-8">

                {{-- Baris Atas: Identitas & Aksi --}}
                <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between lg:gap-8">
                    {{-- Kiri: Logo & Info --}}
                    <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:items-start sm:text-left">
                        <div class="grid size-20 shrink-0 place-items-center rounded-2xl border-4 border-white bg-gradient-to-br from-brand-500 to-brand-400 text-2xl font-extrabold text-white shadow-md ring-1 ring-line sm:size-24">
                            {{ strtoupper(substr($toko->name, 0, 2)) }}
                        </div>

                        <div class="min-w-0 sm:pt-1">
                            <div class="flex flex-wrap items-center justify-center gap-2 sm:justify-start">
                                <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">{{ $toko->name }}</h1>
                                <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2.5 py-0.5 text-[11px] font-bold text-mint">
                                    <span class="grid size-3.5 place-items-center rounded-full bg-mint text-[8px] text-white">✓</span> Terverifikasi
                                </span>
                            </div>

                            <div class="mt-2 flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5 text-[12.5px] text-muted sm:justify-start">
                                <span class="inline-flex items-center gap-1">📍 {{ $toko->city }}, {{ $toko->province }}</span>
                                <span class="hidden text-muted/40 sm:inline">•</span>
                                <span class="inline-flex items-center gap-1"><span class="text-[#FFB800]">⭐</span> 4.9 <span class="text-muted/70">(127 ulasan)</span></span>
                                <span class="hidden text-muted/40 sm:inline">•</span>
                                <span class="inline-flex items-center gap-1">📅 {{ $toko->created_at->diffForHumans() }}</span>
                            </div>

                            <p class="mt-3 line-clamp-2 max-w-xl text-[13px] leading-relaxed text-muted">
                                {{ $toko->description ?? 'Toko ini belum menambahkan deskripsi.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Kanan: Tombol Aksi --}}
                    <div class="flex w-full shrink-0 items-center justify-center gap-2 sm:w-auto md:justify-end md:pt-1">
                        <button class="flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-line bg-white px-4 py-2.5 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500 sm:flex-none">
                            💬 Chat Toko
                        </button>
                        <button class="flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-brand-500 px-5 py-2.5 text-[12.5px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600 sm:flex-none">
                            ♡ Ikuti Toko
                        </button>
                    </div>
                </div>

                <hr class="my-5 border-line sm:my-6">

                {{-- Statistik --}}
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 sm:gap-0 sm:divide-x sm:divide-line">
                    <div class="flex flex-col items-center text-center sm:items-start sm:pl-0 sm:text-left">
                        <div class="text-lg font-extrabold text-ink-900">48</div>
                        <div class="text-[11.5px] text-muted">Produk</div>
                    </div>
                    <div class="flex flex-col items-center text-center sm:items-start sm:pl-6 sm:text-left">
                        <div class="text-lg font-extrabold text-ink-900">342</div>
                        <div class="text-[11.5px] text-muted">Terjual</div>
                    </div>
                    <div class="flex flex-col items-center text-center sm:items-start sm:pl-6 sm:text-left">
                        <div class="text-lg font-extrabold text-ink-900">4.9</div>
                        <div class="text-[11.5px] text-muted">Rating</div>
                    </div>
                    <div class="flex flex-col items-center text-center sm:items-start sm:pl-6 sm:text-left">
                        <div class="text-lg font-extrabold text-ink-900">1 jam</div>
                        <div class="text-[11.5px] text-muted">Respon Chat</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== TAB MENU ===================== --}}
    <div class="sticky top-16 z-30 mt-4 border-b border-line bg-cream/95 backdrop-blur-lg">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <nav class="hide-scrollbar flex gap-1 overflow-x-auto">
                <a href="#" class="relative shrink-0 px-4 py-3 text-[13.5px] font-semibold text-brand-500 after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-brand-500">
                    Produk <span class="ml-1 rounded-full bg-brand-50 px-1.5 py-0.5 text-[10px] text-brand-600">48</span>
                </a>
                <a href="#" class="shrink-0 px-4 py-3 text-[13.5px] font-medium text-muted transition hover:text-ink-900">
                    Ulasan <span class="ml-1 rounded-full bg-cream px-1.5 py-0.5 text-[10px] text-muted">127</span>
                </a>
                <a href="#" class="shrink-0 px-4 py-3 text-[13.5px] font-medium text-muted transition hover:text-ink-900">
                    Tentang Toko
                </a>
            </nav>
        </div>
    </div>

    {{-- ===================== MAIN CONTENT ===================== --}}
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6">

        {{-- Overlay Gelap (Hanya Muncul di Mobile saat Filter dibuka) --}}
        <div id="filterOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden" onclick="closeFilter()"></div>

        <div class="flex gap-6">

            {{-- ===================== SIDEBAR FILTER ===================== --}}
            <aside id="filterDrawer" class="fixed inset-y-0 left-0 z-50 flex w-[280px] max-w-[85vw] -translate-x-full flex-col overflow-y-auto overscroll-contain bg-white p-4 shadow-2xl transition-transform duration-300 ease-out lg:static lg:z-auto lg:w-64 lg:shrink-0 lg:translate-x-0 lg:overflow-visible lg:bg-transparent lg:p-0 lg:shadow-none">

                <div class="space-y-4 lg:sticky lg:top-36">

                    {{-- Header Drawer (Hanya Mobile) --}}
                    <div class="mb-2 flex items-center justify-between lg:hidden">
                        <h2 class="text-base font-bold text-ink-900">Filter Produk</h2>
                        <button onclick="closeFilter()" class="grid size-8 place-items-center rounded-lg border border-line text-sm text-muted transition hover:border-danger hover:text-danger">
                            ✕
                        </button>
                    </div>

                    {{-- Search --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                            </svg>
                            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari di toko ini…"
                                class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <h3 class="mb-3 text-[12.5px] font-bold">Kategori</h3>
                        <ul class="space-y-0.5 text-[12.5px]">
                            <li>
                                <button type="button" wire:click ="resetkategori" class="flex items-center justify-between rounded-lg bg-brand-50 px-2.5 py-2 font-semibold text-brand-600">
                                    <span>Semua Kategori</span>
                                    <span class="text-[10.5px] text-brand-400">48</span>
                                </button>
                            </li>
                            @foreach ($datakategori as $ktg )
                            <li><button wire:click="carikategori({{ $ktg->id }})" class="flex items-center justify-between rounded-lg px-2.5 py-2 transition hover:bg-cream"><span>📱 {{ $ktg->name }}</span><span class="text-[10.5px] text-muted">24</span></button></li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Kondisi --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <h3 class="mb-2.5 text-[12.5px] font-bold">Kondisi</h3>
                        <div class="space-y-1">
                                                  <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-3 py-2 text-sm">
    <input
        type="checkbox"
        wire:model.live="carikondisi"
        value="new"
        class="size-4 rounded border-line accent-brand-500"
    >
    <span>Baru</span>
</label>

<label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-3 py-2 text-sm">
    <input
        type="checkbox"
        wire:model.live="carikondisi"
        value="used"
        class="size-4 rounded border-line accent-brand-500"
    >
    <span>Bekas</span>
</label>
                        </div>
                    </div>

                    {{-- Harga --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <h3 class="mb-2.5 text-[12.5px] font-bold">Harga</h3>
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[10px] font-medium text-muted">Rp</span>
                                <input wire:model="hargamin" type="number" placeholder="Min" class="w-full rounded-lg border border-line bg-white py-2 pl-7 pr-2 text-[11.5px] outline-none transition focus:border-brand-500">
                            </div>
                            <span class="text-muted">-</span>
                            <div class="relative flex-1">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[10px] font-medium text-muted">Rp</span>
                                <input wire:model="hargamax" type="number" placeholder="Max" class="w-full rounded-lg border border-line bg-white py-2 pl-7 pr-2 text-[11.5px] outline-none transition focus:border-brand-500">
                            </div>
                        </div>
                    <button  type="button"
    wire:click="terapkanharga"
    wire:loading.attr="disabled" class="mt-2 w-full rounded-lg bg-ink-900 py-2 text-xs font-semibold text-white transition hover:bg-ink-800">
                        Terapkan Harga
                    </button>
                    </div>

                    {{-- Reset --}}
                    <button wire:click="resetfilter" class="w-full rounded-lg border border-line bg-white py-2.5 text-[12.5px] font-semibold text-muted transition hover:border-brand-500 hover:text-brand-500">
                        ↺ Reset Filter
                    </button>
                </div>
            </aside>

            {{-- ===================== PRODUK AREA ===================== --}}
            <div class="min-w-0 flex-1">

                {{-- Toolbar --}}
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <div class="text-[12.5px] text-muted">
                        Menampilkan <strong class="text-ink-900">{{ $produk->total() }}</strong> produk
                    </div>

                    <div class="flex items-center gap-2">
                        {{-- Tombol Filter Mobile --}}
                        <button onclick="openFilter()" class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-2 text-[12px] font-semibold transition hover:border-brand-500 hover:text-brand-500 lg:hidden">
                            ☰ Filter
                        </button>

                        {{-- Sort --}}
                        <select class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[12px] outline-none transition focus:border-brand-500">
                            <option>Terbaru</option>
                            <option>Termurah</option>
                            <option>Termahal</option>
                            <option>Terlaris</option>
                        </select>
                    </div>
                </div>

                {{-- Grid Produk --}}
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">

                    @forelse ($produk as $item)
                        <a href="{{ route('detail-barang', $item->slug) }}"
                            class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">

                            {{-- Gambar --}}
                            <div class="relative grid aspect-square place-items-center overflow-hidden bg-gray-100">
                                @if ($item->images->isNotEmpty())
                                    <img src="{{ asset('storage/' . $item->images->first()->image_path) }}"
                                        alt="{{ $item->name }}"
                                        class="size-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <span class="text-5xl">📦</span>
                                @endif

                                {{-- Badge Kondisi --}}
                                <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[9.5px] font-bold {{ $item->condition === 'new' ? 'text-mint' : 'text-brand-600' }} backdrop-blur">
                                    {{ $item->condition === 'new' ? 'Baru' : 'Bekas' }}
                                </span>
                            </div>

                            {{-- Info --}}
                            <div class="p-3">
                                <h3 class="line-clamp-2 text-[12.5px] font-semibold leading-snug">
                                    {{ $item->name }}
                                </h3>

                                <div class="mt-1 text-[14px] font-extrabold text-brand-500">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </div>

                                <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-muted">
                                    <span class="truncate">
                                        📍 {{ $toko->city ?? 'Lokasi belum tersedia' }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <div class="text-4xl">📦</div>
                            <h3 class="mt-3 text-sm font-bold text-ink-900">
                                Produk belum tersedia
                            </h3>
                            <p class="mt-1 text-xs text-muted">
                                Toko ini belum memiliki produk aktif.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                {{-- <div class="mt-6">
                    {{ $produk->links() }}
                </div> --}}
                {{-- ===================== PAGINATION ===================== --}}
@if ($produk->hasPages())
    @php
        $halamanAwal = max(1, $produk->currentPage() - 1);
        $halamanAkhir = min($produk->lastPage(), $produk->currentPage() + 1);
    @endphp

    <nav class="mt-10 flex items-center justify-center gap-1.5"
        aria-label="Pagination">

        {{-- SEBELUMNYA --}}
        <button
            type="button"
            wire:click="previousPage"
            @disabled($produk->onFirstPage())
            aria-label="Sebelumnya"
            class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm font-medium text-muted transition hover:border-brand-500 hover:text-brand-500 disabled:cursor-not-allowed disabled:opacity-40">
            ‹
        </button>

        {{-- HALAMAN PERTAMA --}}
        @if ($halamanAwal > 1)
            <button
                type="button"
                wire:click="gotoPage(1)"
                class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm font-medium transition hover:border-brand-500 hover:text-brand-500">
                1
            </button>

            @if ($halamanAwal > 2)
                <span class="px-1 text-sm text-muted">…</span>
            @endif
        @endif

        {{-- HALAMAN DI SEKITAR HALAMAN AKTIF --}}
        @for ($halaman = $halamanAwal; $halaman <= $halamanAkhir; $halaman++)
            <button
                type="button"
                wire:click="gotoPage({{ $halaman }})"
                @if ($produk->currentPage() == $halaman)
                    aria-current="page"
                @endif
                @class([
                    'grid size-9 place-items-center rounded-lg text-sm transition',
                    'bg-brand-500 font-bold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)]' => $produk->currentPage() == $halaman,
                    'border border-line bg-white font-medium hover:border-brand-500 hover:text-brand-500' => $produk->currentPage() != $halaman,
                ])>
                {{ $halaman }}
            </button>
        @endfor

        {{-- HALAMAN TERAKHIR --}}
        @if ($halamanAkhir < $produk->lastPage())
            @if ($halamanAkhir < $produk->lastPage() - 1)
                <span class="px-1 text-sm text-muted">…</span>
            @endif

            <button
                type="button"
                wire:click="gotoPage({{ $produk->lastPage() }})"
                class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm font-medium transition hover:border-brand-500 hover:text-brand-500">
                {{ $produk->lastPage() }}
            </button>
        @endif

        {{-- BERIKUTNYA --}}
        <button
            type="button"
            wire:click="nextPage"
            @disabled(!$produk->hasMorePages())
            aria-label="Berikutnya"
            class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm font-medium text-muted transition hover:border-brand-500 hover:text-brand-500 disabled:cursor-not-allowed disabled:opacity-40">
            ›
        </button>

    </nav>
@endif

            </div>
        </div>
    </main>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="mt-12 border-t border-line bg-white py-8">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 text-[13px] text-muted sm:px-6">
            <div class="flex items-center gap-2 text-[15px] font-extrabold tracking-tight text-ink-900">
                <span class="grid size-8 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-sm text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">🛒</span>
                Pasarku
            </div>
            <span>© 2026 Pasarku. All rights reserved.</span>
            <div class="flex gap-5">
                <a href="#" class="transition hover:text-brand-500">Bantuan</a>
                <a href="#" class="transition hover:text-brand-500">Syarat</a>
                <a href="#" class="transition hover:text-brand-500">Privasi</a>
            </div>
        </div>
    </footer>

    {{-- ===================== SCRIPT UNTUK FILTER MOBILE ===================== --}}
    <script>
        function openFilter() {
            const drawer = document.getElementById('filterDrawer');
            const overlay = document.getElementById('filterOverlay');
            if (!drawer || !overlay) return;
            drawer.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeFilter() {
            const drawer = document.getElementById('filterDrawer');
            const overlay = document.getElementById('filterOverlay');
            if (!drawer || !overlay) return;
            drawer.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Auto close kalau layar di-resize ke desktop
        if (window._filterResize) {
            window.removeEventListener('resize', window._filterResize);
        }
        window._filterResize = () => {
            if (window.innerWidth >= 1024) closeFilter();
        };
        window.addEventListener('resize', window._filterResize);
    </script>

</div>
