
<?php

use App\Models\categories;
use App\Models\districts;
use App\Models\Listing;
use App\Models\provinces;
use App\Models\regencies;
use App\Models\Stores;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

// Properti filter
public string $search = '';
public string $carikategori = '';

public array $carikondisi = [];

public string $hargaMin = '';
public string $hargaMax = '';

public string $hargaMinAktif = '';
public string $hargaMaxAktif = '';

public $cariprovinsi = '';
public $carikabupaten = '';
public $carikecamatan = '';

public function updatedSearch()
{
    $this->resetPage();
}

public function updatedCarikategori()
{
    $this->resetPage();
}

public function updatedCarikondisi()
{
    $this->resetPage();
}

public function updatedCariwilayah()
{
    $this->resetPage();
}

// Hapus satu kondisi
public function hapusKondisi($kondisi)
{
    $this->carikondisi = array_values(
        array_diff($this->carikondisi, [$kondisi])
    );

    $this->resetPage();
}

// Hapus filter harga
public function hapusHarga()
{
    $this->reset([
        'hargaMin',
        'hargaMax',
        'hargaMinAktif',
        'hargaMaxAktif',
    ]);

    $this->resetPage();
}

// Hapus pencarian
public function hapusPencarian()
{
    $this->search = '';
    $this->resetPage();
}

public function pilihKategori($id)
{
    // Jika kategori yang sama diklik, cukup buka/tutup dropdown
    if ($this->carikategori == $id) {
        $this->carikategori = '';
    } else {
        $this->carikategori = (string) $id;
    }

    $this->resetPage();
}


public function resetKategori()
{
    $this->carikategori = '';

    $this->resetPage();
}

// Terapkan rentang harga
public function terapkanHarga()
{
    $this->validate([
        'hargaMin' => 'nullable|numeric|min:0',
        'hargaMax' => 'nullable|numeric|min:0|gte:hargaMin',
    ]);

    $this->hargaMinAktif = $this->hargaMin;
    $this->hargaMaxAktif = $this->hargaMax;

    $this->resetPage();
}

// Reset semua filter
public function resetFilter()
{
    $this->reset([
        'search',
        'carikategori',
        'carikondisi',
        'hargaMin',
        'hargaMax',
        'hargaMinAktif',
        'hargaMaxAktif',
        'cariprovinsi',
        'carikabupaten',
        'carikecamatan',
    ]);

    $this->resetPage();
}


    public function render()
    {

$kategori = categories::query()
    ->whereNull('parent_id')
    ->whereNull('store_id')
    ->where('is_active', true)
    ->withCount([
        'listings' => function ($query) {
            $query->where('status', 'active');
        }
    ])
    ->with([
        'children' => function ($query) {
            $query->where('is_active', true)
                ->withCount([
                    'listings' => function ($q) {
                        $q->where('status', 'active');
                    }
                ]);
        }
    ])
    ->get()
    ->map(function ($item) {
        $jumlahProdukAnak = $item->children->sum('listings_count');

        $item->listings_count += $jumlahProdukAnak;

        return $item;
    });

$produk = Listing::query()
    ->with('store')
   ->with([
        'images' => function ($query) {
            $query->where('is_primary', 1);
        }
    ])
    // Pencarian nama
    ->when($this->search, function ($query) {
        $query->where('name', 'like', '%' . $this->search . '%');
    })

    // Filter kategori utama
->when($this->carikategori !== '', function ($query) {
    $idKategori = (int) $this->carikategori;

    $query->where(function ($q) use ($idKategori) {
        $q->where('category_id', $idKategori)
            ->orWhereIn(
                'category_id',
                categories::query()
                    ->select('id')
                    ->where('parent_id', $idKategori)
            );
    });
})

    // Kondisi
    ->when($this->carikondisi, function ($query) {
        $query->whereIn('condition', $this->carikondisi);
    })

    // Harga minimum
    ->when($this->hargaMinAktif !== '', function ($query) {
        $query->where('price', '>=', $this->hargaMinAktif);
    })

    // Harga maksimum
    ->when($this->hargaMaxAktif !== '', function ($query) {
        $query->where('price', '<=', $this->hargaMaxAktif);
    })

// Filter wilayah
->when($this->cariprovinsi, function ($query) {
    $query->whereHas('store', function ($q) {
        $q->where('province_id', $this->cariprovinsi);
    });
})

->when($this->carikabupaten, function ($query) {
    $query->whereHas('store', function ($q) {
        $q->where('regencies_id', $this->carikabupaten);
    });
})

->when($this->carikecamatan, function ($query) {
    $query->whereHas('store', function ($q) {
        $q->where('district_id', $this->carikecamatan);
    });
})

    ->latest()
    ->paginate(12);
    $kategoriAktif = $this->carikategori !== ''
    ? categories::find($this->carikategori)
    : null;
$totalSemuaProduk = Listing::count();
$provinsi = provinces::select(['id','name'])->get();
$kabupaten = regencies::query()->select(['id', 'name', 'province_id'])
    ->when($this->cariprovinsi, function ($query) {
        $query->where('province_id', $this->cariprovinsi);
    })->orderBy('name')->get();
$kecamatan = districts::select(['id','name','regency_id'])->when($this->carikabupaten,function ($query){
    $query->where('regency_id',$this->carikabupaten);
})->orderBy('name')->get();
        return $this->view([
            'produk' => $produk,
            'kategori' => $kategori,
            'kategoriAktif' => $kategoriAktif,
            'totalSemuaProduk' => $totalSemuaProduk,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,

        ])->layout('layouts.home');
    }
};
?>

<div>
    {{-- Smile, breathe, and go slowly. - Thich Nhat Hanh --}}

{{-- @include('header') --}}
    {{-- ===================== NAVBAR ===================== --}}
    <header class="sticky top-0 z-40 border-b border-line bg-cream/90 backdrop-blur-lg">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:gap-4 sm:px-6">

            {{-- logo --}}
            <a href="/" class="flex shrink-0 items-center gap-2 text-xl font-extrabold tracking-tight">
                <span class="grid size-9 place-items-center rounded-[10px] bg-gradient-to-br from-brand-500 to-brand-400 text-base text-white shadow-[0_6px_18px_rgba(255,107,53,.35)]">🛒</span>
                <span class="hidden sm:inline">Pasarku</span>
            </a>

            {{-- search (md+) --}}
            <div class="hidden flex-1 md:block">
                <div class="relative max-w-xl">
                    <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input
                    wire:model.live.debounce.400ms="search"
                        type="text"
                        placeholder="Cari barang baru, bekas, atau masih layak pakai…"
                        class="w-full rounded-xl border border-line bg-white py-2.5 pl-11 pr-4 text-sm outline-none transition placeholder:text-muted/70 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                    >
                </div>
            </div>

            {{-- actions --}}
           {{-- actions --}}
<div class="ml-auto flex items-center gap-2.5">
    <a href="#" class="hidden items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600 sm:inline-flex">
        <span>+ Jual Barang</span>
    </a>

    <button type="button" class="relative grid size-10 place-items-center rounded-xl border border-line bg-white text-lg transition hover:border-brand-500" aria-label="Chat">
        💬
    </button>

    <button type="button" class="relative grid size-10 place-items-center rounded-xl border border-line bg-white text-lg transition hover:border-brand-500" aria-label="Keranjang">
        🛒
        <span class="absolute -right-1.5 -top-1.5 grid size-5 place-items-center rounded-full bg-brand-500 text-[10px] font-bold text-white">
            3
        </span>
    </button>

    {{-- Avatar + Dropdown Akun --}}
    <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
      <button
    type="button"
    @click="open = !open"
    :aria-expanded="open"
    title="{{ Auth::user()->name ?? 'Tamu' }}"
    class="inline-flex h-10 max-w-40 items-center gap-1.5 rounded-xl bg-gradient-to-br from-ink-800 to-ink-900 px-3.5 text-xs font-semibold text-white transition hover:opacity-90"
>
    <span class="truncate"> {{ Auth::user()->name ?? 'Tamu' }}</span>
    <span class="text-[10px] text-white/70 transition-transform duration-150" :class="open ? 'rotate-180' : ''">▾</span>
</button>

        <div
            x-show="open"
            x-cloak
            @click.outside="open = false"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
            class="absolute right-0 z-50 mt-2 w-56 origin-top-right rounded-2xl border border-line bg-white p-1.5 shadow-lg"
        >
            <div class="border-b border-line px-3 py-2">
                <p class="truncate text-sm font-semibold text-ink-900">{{ Auth::user()->name ?? 'Tamu'}}</p>
                <p class="truncate text-xs text-muted">{{ Auth::user()->email ?? 'Tamu@gmail.com' }}</p>
            </div>

           <div class="mt-1 space-y-0.5">

@auth
    @if (Auth::user()->usertoko)
        {{-- Jika sudah punya toko --}}
        <a
            href="{{ route('dashboard-seller') }}"
            @click="open = false"
            class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-ink-800 transition hover:bg-brand-50 hover:text-brand-600"
        >
            <span>👤</span>
            <span>Tokoku</span>
        </a>
@endauth

    @else
        {{-- Jika belum punya toko --}}
        <a
            href="{{ route('daftar-sebagai-penjual') }}"
            @click="open = false"
            class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-ink-800 transition hover:bg-brand-50 hover:text-brand-600"
        >
            <span>🏪</span>
            <span>Daftar sebagai Penjual</span>
        </a>
    @endif

</div>
        </div>
    </div>

    @auth
         {{-- Tombol Logout --}}
    <form action="{{ route('logout') }}" method="POST" class="inline-flex">
        @csrf
        <button type="submit" class="inline-flex h-10 items-center rounded-xl border border-line bg-white px-3.5 text-xs font-semibold text-ink-800 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">
            Logout
        </button>
    </form>
    @endauth

</div>
        </div>
    </header>


    {{-- ===================== LAYOUT ===================== --}}
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:flex lg:gap-8">

        {{-- overlay mobile --}}
        <div
            id="filterOverlay"
            class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden"
            onclick="closeFilter()"
        ></div>

        {{-- ===================== SIDEBAR FILTER ===================== --}}
        <aside
            id="filterDrawer"
            class="fixed inset-y-0 left-0 z-50 w-80 max-w-[85vw] -translate-x-full overflow-y-auto overscroll-contain bg-white p-5 shadow-2xl transition-transform duration-300 ease-out lg:static lg:z-auto lg:w-64 lg:shrink-0 lg:translate-x-0 lg:overflow-visible lg:bg-transparent lg:p-0 lg:shadow-none"
        >
            <div class="lg:sticky lg:top-20 lg:max-h-[calc(100vh-6rem)] lg:overflow-y-auto lg:pr-1">

                {{-- close mobile --}}
                <div class="mb-4 flex items-center justify-between lg:hidden">
                    <span class="text-base font-bold">Filter</span>
                    <button onclick="closeFilter()" class="grid size-8 place-items-center rounded-lg border border-line text-sm text-muted transition hover:border-brand-500 hover:text-brand-500">
                        ✕
                    </button>
                </div>

                {{-- heading desktop --}}
                <div class="mb-4 hidden items-center justify-between lg:flex">
                    <span class="text-sm font-bold uppercase tracking-wider text-muted">Filter</span>
                    <button class="text-[11px] font-semibold text-brand-500 hover:text-brand-600">Reset</button>
                </div>


{{-- ===================== KATEGORI ===================== --}}
<div class="mb-5 border-b border-line pb-5">

    <h3 class="mb-2.5 text-sm font-bold">Kategori</h3>

    <ul class="space-y-0.5">

        {{-- SEMUA KATEGORI --}}
        <li>
            <button
                type="button"
                wire:click="resetKategori"
                @class([
                    'flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm transition',
                    'bg-brand-50 font-semibold text-brand-600' => $carikategori === '',
                    'hover:bg-cream' => $carikategori !== '',
                ])
            >
                <span class="flex items-center gap-2">
                    <span class="text-base">🏷️</span>
                    Semua Kategori
                </span>

                <span class="text-[11px] font-medium text-brand-400">
                    {{ $totalSemuaProduk }}
                </span>
            </button>
        </li>

{{-- KATEGORI UTAMA --}}
@foreach ($kategori as $item)

    <li wire:key="kategori-{{ $item->id }}">

        <button
            type="button"
            wire:click="pilihKategori({{ $item->id }})"
            @class([
                'flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm transition',
                'bg-brand-50 font-semibold text-brand-600' => $carikategori == $item->id,
                'hover:bg-cream' => $carikategori != $item->id,
            ])
        >

            <span class="flex items-center gap-2">
                <span class="text-base">📦</span>
                {{ $item->name }}
            </span>

            <span class="text-[11px] text-muted">
                {{ $item->listings_count }}
            </span>

        </button>

    </li>

@endforeach

    </ul>

</div>


                {{-- KONDISI --}}
                <div class="mb-5 border-b border-line pb-5">
                    <h3 class="mb-2.5 text-sm font-bold">Kondisi</h3>
                    <div class="space-y-0.5">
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

                {{-- RENTANG HARGA --}}
                <div class="mb-5 border-b border-line pb-5">
                    <h3 class="mb-2.5 text-sm font-bold">Rentang Harga</h3>
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[11px] font-medium text-muted">Rp</span>
                            <input wire:model="hargaMin" type="number" placeholder="Min" class="w-full rounded-lg border border-line bg-white py-2 pl-8 pr-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        </div>
                        <span class="text-muted">—</span>
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[11px] font-medium text-muted">Rp</span>
                            <input wire:model="hargaMax" type="number" placeholder="Max" class="w-full rounded-lg border border-line bg-white py-2 pl-8 pr-2 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        </div>
                    </div>
                    <button  type="button"
    wire:click="terapkanHarga"
    wire:loading.attr="disabled" class="mt-2 w-full rounded-lg bg-ink-900 py-2 text-xs font-semibold text-white transition hover:bg-ink-800">
                        Terapkan Harga
                    </button>
                </div>

{{-- ===================== FILTER LOKASI ===================== --}}
<div class="mb-5 border-b border-line pb-5">
    <div class="mb-3 flex items-center gap-2">
        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-500/10 text-brand-500">
            <i class="fa-solid fa-location-dot text-xs"></i>
        </div>
        <h3 class="text-sm font-bold text-heading">Lokasi Penjual</h3>
    </div>

    <div class="space-y-3">

        {{-- PROVINSI --}}
        <div>
            <label for="cariprovinsi" class="mb-1.5 block text-xs font-semibold text-muted">
                Provinsi
            </label>

            <select
                id="cariprovinsi"
                wire:model.live="cariprovinsi"
                class="w-full cursor-pointer rounded-xl border border-line bg-white px-3 py-2.5 text-[13px] text-heading outline-none transition hover:border-brand-500/50 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"
            >
                <option value="">Semua provinsi</option>
                @foreach ($provinsi as $prov)
                    <option value="{{ $prov->id }}">
                        {{ $prov->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- KABUPATEN --}}
        <div>
            <label for="carikabupaten" class="mb-1.5 block text-xs font-semibold text-muted">
                Kabupaten / Kota
            </label>

            <select
                id="carikabupaten"
                wire:model.live="carikabupaten"
                {{-- @disabled(!$cariprovinsi) --}}
                class="w-full cursor-pointer rounded-xl border border-line bg-white px-3 py-2.5 text-[13px] text-heading outline-none transition hover:border-brand-500/50 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-muted"
            >
                <option value="">Semua kabupaten / kota</option>
                @foreach ($kabupaten as $kab)
                    <option value="{{ $kab->id }}">
                        {{ $kab->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- KECAMATAN --}}
        <div>
            <label for="carikecamatan" class="mb-1.5 block text-xs font-semibold text-muted">
                Kecamatan
            </label>

            <select
                id="carikecamatan"
                wire:model.live="carikecamatan"
                {{-- @disabled(!$carikabupaten) --}}
                class="w-full cursor-pointer rounded-xl border border-line bg-white px-3 py-2.5 text-[13px] text-heading outline-none transition hover:border-brand-500/50 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-muted"
            >
                <option value="">Semua kecamatan</option>
                @foreach ($kecamatan as $kec)
                    <option value="{{ $kec->id }}">
                        {{ $kec->name }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>
</div>


                {{-- reset --}}
                <button  type="button"
    wire:click="resetFilter" class="flex w-full items-center justify-center gap-2 rounded-lg border border-line py-2.5 text-sm font-semibold text-muted transition hover:border-brand-500 hover:text-brand-500">
                    <span>↺</span> Reset Semua Filter
                </button>

            </div>
        </aside>

        {{-- ===================== MAIN CONTENT ===================== --}}
        <main class="min-w-0 lg:flex-1">

            {{-- search mobile --}}
            <div class="mb-4 md:hidden">
                <div class="relative">
                    <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input
                        type="text"
                        placeholder="Cari barang…"
                        class="w-full rounded-xl border border-line bg-white py-2.5 pl-11 pr-4 text-sm outline-none transition placeholder:text-muted/70 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                    >
                </div>
            </div>

            {{-- toolbar --}}
            <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-[22px] font-extrabold tracking-tight sm:text-2xl">Semua Produk</h1>
                    <p class="mt-0.5 text-[13px] text-muted">
                        Menampilkan <strong class="font-semibold text-ink-900">{{$totalSemuaProduk}}</strong> produk dari seluruh Indonesia
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    {{-- filter btn mobile --}}
                    <button
                        onclick="openFilter()"
                        class="flex items-center gap-2 rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm font-semibold transition hover:border-brand-500 hover:text-brand-500 lg:hidden"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        Filter
                    </button>

                    {{-- sort --}}
                    <select class="rounded-xl border border-line bg-white py-2.5 pl-3.5 pr-9 text-sm font-medium outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        <option>Terbaru</option>
                        <option>Termurah</option>
                        <option>Termahal</option>
                        <option>Terdekat</option>
                        <option>Paling Populer</option>
                    </select>
                </div>
            </div>


{{-- ===================== ACTIVE FILTER CHIPS ===================== --}}
@php
    $adaFilter = $search !== ''
        || $kategoriAktif
        || count($carikondisi) > 0
        || $hargaMinAktif !== ''
        || $hargaMaxAktif !== '';
@endphp

@if ($adaFilter)
    <div class="mb-4 flex flex-wrap items-center gap-2">

        {{-- PENCARIAN --}}
        @if ($search !== '')
            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600">
                {{ $search }}

                <button type="button"
                    wire:click="hapusPencarian"
                    class="text-brand-400 transition hover:text-brand-600"
                    aria-label="Hapus pencarian">
                    ✕
                </button>
            </span>
        @endif

        {{-- KATEGORI --}}
        @if ($kategoriAktif)
            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600">
                {{ $kategoriAktif->name }}

                <button type="button"
                    wire:click="resetKategori"
                    class="text-brand-400 transition hover:text-brand-600"
                    aria-label="Hapus kategori">
                    ✕
                </button>
            </span>
        @endif

        {{-- KONDISI --}}
        @foreach ($carikondisi as $kondisi)
            <span wire:key="chip-kondisi-{{ $kondisi }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600">

                {{ ucfirst(str_replace('_', ' ', $kondisi)) }}

                <button type="button"
                    wire:click="hapusKondisi('{{ $kondisi }}')"
                    class="text-brand-400 transition hover:text-brand-600"
                    aria-label="Hapus kondisi">
                    ✕
                </button>
            </span>
        @endforeach

        {{-- HARGA --}}
        @if ($hargaMinAktif !== '' || $hargaMaxAktif !== '')
            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600">

                Harga:
                {{ $hargaMinAktif !== '' ? 'Rp '.number_format((float) $hargaMinAktif, 0, ',', '.') : '0' }}
                –
                {{ $hargaMaxAktif !== '' ? 'Rp '.number_format((float) $hargaMaxAktif, 0, ',', '.') : 'Tanpa batas' }}

                <button type="button"
                    wire:click="hapusHarga"
                    class="text-brand-400 transition hover:text-brand-600"
                    aria-label="Hapus harga">
                    ✕
                </button>
            </span>
        @endif

        {{-- RESET SEMUA --}}
        <button type="button"
            wire:click="resetFilter"
            class="ml-1 text-xs font-semibold text-muted underline-offset-2 transition hover:text-brand-500 hover:underline">
            Reset semua
        </button>

    </div>
@endif


            {{-- ===================== PRODUCT GRID ===================== --}}
            {{-- CATATAN: ganti section ini dengan @forelse($products as $product) ... @empty ... @endforelse --}}
<div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-2 xl:grid-cols-3">

    @forelse ($produk as $item)

        <article wire:key="listing-{{ $item->id }}"
            class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">

            {{-- FOTO PRODUK --}}
            <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-6xl">

                @if ($item->images->isNotEmpty())
    <img
        src="{{ Storage::url($item->images->first()->image_path) }}"
        alt="{{ $item->name }}"
        class="h-full w-full object-cover"
    >
@endif

                <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-brand-600 backdrop-blur">
                    {{ $item->condition ?? 'Produk' }}
                </span>

                <button type="button"
                    class="absolute right-2.5 top-2.5 grid size-7 place-items-center rounded-full bg-white/95 text-sm text-muted backdrop-blur transition hover:text-brand-500">
                    ♡
                </button>
            </div>

            {{-- INFORMASI PRODUK --}}
            <div class="p-3 sm:p-4">

                <h3 class="line-clamp-2 text-[13.5px] font-semibold leading-snug sm:text-sm">
                    {{ $item->name }}
                </h3>

                <div class="mt-1 text-base font-extrabold text-brand-500 sm:text-lg">
                    Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}
                </div>

                <div class="mt-2 flex items-center justify-between text-[11px] text-muted">
                    <span class="truncate">
                        📍 {{ $item->store->district ?? '-' }},
                            {{ $item->store->city ?? '-' }},
                            {{ $item->store->province ?? '-' }}
                    </span>

                    <span class="shrink-0">
                        {{ $item->created_at->diffForHumans() }}
                    </span>
                </div>

                {{-- INFORMASI TOKO --}}
                <div class="mt-2.5 flex items-center gap-1.5 border-t border-line pt-2.5">

                    <div class="grid size-5.5 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-[9px] font-bold text-white">
                        {{ strtoupper(substr($item->store->name ?? 'T', 0, 1)) }}
                    </div>

                    <span class="truncate text-[11px] font-medium">
                        {{ $item->store->name ?? 'Penjual' }}
                    </span>

                </div>

                {{-- TOMBOL DETAIL --}}
<a href="{{ route('detail-barang', $item->slug) }}" wire:navigate
    class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-brand-600">

    Lihat Detail
    <span>→</span>

</a>
            </div>
        </article>

    @empty

        <div class="col-span-full py-12 text-center text-sm text-muted">
            Produk tidak ditemukan.
        </div>

    @endforelse

</div>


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


        </main>
    </div>

@include('footer')
@push('scripts')
    <script>
        const drawer  = document.getElementById('filterDrawer');
        const overlay = document.getElementById('filterOverlay');

        function openFilter() {
            drawer.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeFilter() {
            drawer.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }
        // tutup otomatis kalau resize ke desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) closeFilter();
        });
    </script>
@endpush




</div>
