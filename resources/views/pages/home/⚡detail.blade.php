<?php

use App\Models\Listing;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

new class extends Component
{
    public Listing $datalisting;
    public int $activeImageIndex = 0;

    public function mount(string $slug): void
    {
        $this->datalisting = Listing::with(['images', 'store'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();
    }

    public function setActiveImage(int $index): void
    {
        $this->activeImageIndex = max(
            0,
            min($index, $this->datalisting->images->count() - 1)
        );
    }

    public function prevImage(): void
    {
        $this->activeImageIndex = max(
            0,
            $this->activeImageIndex - 1
        );
    }

    public function nextImage(): void
    {
        $this->activeImageIndex = min(
            $this->datalisting->images->count() - 1,
            $this->activeImageIndex + 1
        );
    }

public function render()
{


    return $this->view()->layout('layouts.home');
}
};
?>

<div>
    {{-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca --}}

     {{-- ===================== HEADER ===================== --}}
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

    {{-- ===================== BREADCRUMB ===================== --}}
    <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6">
        <nav class="flex flex-wrap items-center gap-1.5 text-[13px] text-muted" aria-label="Breadcrumb">
            <a href="/" class="transition hover:text-brand-500">Beranda</a>
            <span class="text-muted/50">/</span>
            <a href="#" class="transition hover:text-brand-500">Elektronik</a>
            <span class="text-muted/50">/</span>
            <a href="#" class="transition hover:text-brand-500">Smartphone</a>
            <span class="text-muted/50">/</span>
            <span class="font-medium text-ink-900 line-clamp-1">iPhone 12 Pro</span>
        </nav>
    </div>

    {{-- ===================== MAIN ===================== --}}
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6">

        <div class="grid gap-6 lg:grid-cols-[1.15fr_1fr] xl:gap-8">

            {{-- ===================== KIRI: GALERI & DESKRIPSI ===================== --}}
<section>
    @php
        $images = $datalisting->images ?? collect();
        $activeImage = $images->get($activeImageIndex);
        $extraCount = max(0, $images->count() - 5);
    @endphp

    {{-- GAMBAR UTAMA --}}
    <div class="relative overflow-hidden rounded-2xl border border-line bg-linear-to-br from-[#FFD9C2] to-[#FFB085]">
        <div class="grid aspect-square place-items-center">
            @if ($activeImage && !empty($activeImage->image_path))
                <img
                    src="{{ asset('storage/' . $activeImage->image_path) }}"
                    alt="{{ $datalisting->name }}"
                    class="h-full w-full object-cover"
                >
            @else
                <div class="text-[120px] sm:text-[160px]">📱</div>
            @endif
        </div>

        {{-- Tombol Prev / Next jika gambar lebih dari 1 --}}
        @if ($images->count() > 1)
            <button
                type="button"
                wire:click="prevImage"
                aria-label="Gambar sebelumnya"
                class="absolute left-3 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-sm font-bold text-ink-900 shadow-sm backdrop-blur transition hover:bg-white"
            >
                ‹
            </button>
            <button
                type="button"
                wire:click="nextImage"
                aria-label="Gambar berikutnya"
                class="absolute right-3 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-sm font-bold text-ink-900 shadow-sm backdrop-blur transition hover:bg-white"
            >
                ›
            </button>
        @endif

        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-[11px] font-bold text-brand-600 shadow-sm backdrop-blur">
            {{ $datalisting->condition === 'new' ? 'Baru' : 'Bekas' }}
        </span>

        <button
            type="button"
            class="absolute right-4 top-4 grid size-9 place-items-center rounded-full bg-white/95 text-base text-muted shadow-sm backdrop-blur transition hover:text-brand-500"
            aria-label="Simpan ke wishlist"
        >
            ♡
        </button>
    </div>

    {{-- THUMBNAIL --}}
    <div class="mt-3 grid grid-cols-5 gap-2 sm:gap-3">
        @if ($images->isNotEmpty())
            @foreach ($images->take(5) as $index => $img)
                <button
                    type="button"
                    wire:click="setActiveImage({{ $index }})"
                    class="relative overflow-hidden rounded-xl border-2 transition {{ $activeImageIndex === $index ? 'border-brand-500' : 'border-line hover:border-brand-400' }} bg-cream"
                >
                    <img
                        src="{{ asset('storage/' . $img->image_path) }}"
                        alt="{{ $datalisting->name }} - {{ $index + 1 }}"
                        class="aspect-square w-full object-cover"
                    >
                    @if ($loop->last && $extraCount > 0)
                        <span class="absolute inset-0 grid place-items-center bg-ink-900/60 text-sm font-bold text-white">
                            +{{ $extraCount }}
                        </span>
                    @endif
                </button>
            @endforeach
        @else
            <button type="button" class="relative overflow-hidden rounded-xl border-2 border-brand-500 bg-linear-to-br from-[#FFD9C2] to-[#FFB085] transition">
                <div class="grid aspect-square place-items-center text-2xl sm:text-3xl">📱</div>
            </button>
        @endif
    </div>

    {{-- DESKRIPSI (DESKTOP) --}}
    <div class="mt-6 hidden rounded-2xl border border-line bg-white p-6 lg:block">
        <h2 class="mb-3 text-lg font-bold">Deskripsi Produk</h2>
        <div class="space-y-2.5 whitespace-pre-line text-[14px] leading-relaxed text-ink-800/90">
            {{ $datalisting->description }}
        </div>
    </div>
</section>

            {{-- ===================== KANAN: INFO & AKSI ===================== --}}
            <section>

                <h1 class="text-xl font-extrabold leading-snug tracking-tight sm:text-2xl">
                    {{ $datalisting->name }}
                </h1>

                <div class="mt-2.5 flex flex-wrap items-center gap-3 text-[13px] text-muted">
                    <span>📍 {{ $datalisting->store->district }},{{ $datalisting->store->city }},{{  $datalisting->store->province  }}</span>
                    <span class="text-muted/40">•</span>
                    <span>🕒 {{ $datalisting->created_at->diffForHumans() }}</span>
                    <span class="text-muted/40">•</span>
                    <span>👁️ 1.284 dilihat</span>
                </div>

                {{-- Harga --}}
                <div class="mt-4 rounded-2xl border border-line bg-white p-5">
                    <div class="text-3xl font-extrabold tracking-tight text-brand-500 sm:text-4xl">
                        Rp {{ number_format($datalisting->price, 0, ',', '.') }}
                    </div>
                    {{-- <div class="mt-1.5 flex items-center gap-2 text-[12.5px] text-muted">
                        <span class="line-through">Rp 7.200.000</span>
                        <span class="rounded-full bg-mint/10 px-2 py-0.5 text-[11px] font-bold text-mint">Hemat 10%</span>
                    </div> --}}

                    {{-- <div class="mt-4 grid grid-cols-3 gap-2 border-t border-line pt-4 text-center">
                        <div>
                            <div class="text-base font-extrabold">89%</div>
                            <div class="text-[11px] text-muted">Baterai</div>
                        </div>
                        <div class="border-x border-line">
                            <div class="text-base font-extrabold">128GB</div>
                            <div class="text-[11px] text-muted">Penyimpanan</div>
                        </div>
                        <div>
                            <div class="text-base font-extrabold">95%</div>
                            <div class="text-[11px] text-muted">Mulus</div>
                        </div>
                    </div> --}}
                </div>

                {{-- Chip kondisi --}}
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600">
                        🏷️ Bekas
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8FFF8] px-3 py-1.5 text-xs font-semibold text-mint">
                        ✓ Masih Layak Pakai
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EEF2FF] px-3 py-1.5 text-xs font-semibold text-[#4F46E5]">
                        ⚡ Respon Cepat
                    </span>
                </div>

                {{-- Kartu penjual --}}
                <div class="mt-4 rounded-2xl border border-line bg-white p-5">
                    <div class="flex items-center gap-3">
                        <div class="grid size-12 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-sm font-bold text-white">
                            RA
                        </div>
                        <div class="min-w-0 flex-1">
<div class="flex items-center justify-between gap-2">
    <div class="flex min-w-0 items-center gap-1.5">
        <h3 class="truncate text-[15px] font-bold text-ink-900">
            {{ $datalisting->store?->name ?? 'Toko Pasarku' }}
        </h3>

        @if ($datalisting->store?->verification_status === 'verified')
            <span
                class="grid size-4 shrink-0 place-items-center rounded-full bg-mint text-[9px] font-bold text-white"
                title="Toko Terverifikasi"
            >
                ✓
            </span>
        @endif
    </div>

    @if ($datalisting->store)
        <a
            {{-- href="{{ route('toko.detail', $datalisting->store->slug ?? $datalisting->store->id) }}" --}}
            href=""
            wire:navigate
            class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-line bg-cream px-2.5 py-1 text-[11.5px] font-semibold text-ink-900 transition hover:border-brand-500 hover:bg-brand-50 hover:text-brand-500"
        >
            <span>Lihat Toko</span>
            <span aria-hidden="true">→</span>
        </a>
    @endif
</div>
                            <div class="mt-0.5 flex flex-wrap items-center gap-2 text-[12px] text-muted">
                                <span class="text-[#FFB800]">⭐ 4.9</span>
                                <span>(127 ulasan)</span>
                                <span class="text-muted/40">•</span>
                                <span>{{ $datalisting->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2 rounded-xl bg-cream py-3 text-center text-[12px]">
                        <div>
                            <div class="text-base font-extrabold text-ink-900">{{ $datalisting->stock }}</div>
                            <div class="text-muted">Produk</div>
                        </div>
                        <div class="border-x border-line">
                            <div class="text-base font-extrabold text-ink-900">98%</div>
                            <div class="text-muted">Ulasan</div>
                        </div>
                        <div>
                            <div class="text-base font-extrabold text-ink-900">1 jam</div>
                            <div class="text-muted">Respon</div>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center gap-2 text-[12px] text-muted">
                        <span class="text-mint">●</span>
                        <span>Online 5 menit lalu</span>
                    </div>
                </div>

                {{-- Aksi utama --}}
                <div class="mt-4 space-y-2.5">
                    <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-500 py-3.5 text-[15px] font-semibold text-white shadow-[0_8px_22px_rgba(255,107,53,.35)] transition hover:-translate-y-0.5 hover:bg-brand-600 active:translate-y-0">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                        Chat Penjual
                    </button>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button class="flex items-center justify-center gap-2 rounded-xl border border-line bg-white py-3 text-[14px] font-semibold text-ink-900 transition hover:border-brand-500 hover:text-brand-500">
                            🛒 + Keranjang
                        </button>
                        <button class="flex items-center justify-center gap-2 rounded-xl border border-line bg-white py-3 text-[14px] font-semibold text-ink-900 transition hover:border-brand-500 hover:text-brand-500">
                            ♡ Simpan
                        </button>
                    </div>
                </div>

                {{-- Info kepercayaan --}}
                <div class="mt-4 space-y-2.5 rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start gap-2.5 text-[13px]">
                        <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[11px] text-mint">🛡️</span>
                        <div>
                            <div class="font-semibold text-ink-900">Transaksi</div>
                            <p class="text-[12px] text-muted">Untuk Saat ini pembayaran masih manual yaitu via COD atau datang ke toko penjual dan bisa menggunakan jnt</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5 text-[13px]">
                        <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-50 text-[11px] text-brand-500">💬</span>
                        <div>
                            <div class="font-semibold text-ink-900">Nego Langsung</div>
                            <p class="text-[12px] text-muted">Chat penjual dulu untuk tanya kondisi, nego harga, atau atur COD.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5 text-[13px]">
                        <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-[#EEF2FF] text-[11px] text-[#4F46E5]">📦</span>
                        <div>
                            <div class="font-semibold text-ink-900">Pengiriman Fleksibel</div>
                            <p class="text-[12px] text-muted">COD di Jakarta Selatan atau kirim via ekspedisi ke seluruh Indonesia.</p>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi (mobile) --}}
                <div class="mt-4 rounded-2xl border border-line bg-white p-5 lg:hidden">
                    <h2 class="mb-2.5 text-base font-bold">Deskripsi Produk</h2>
                    <div class="space-y-2.5 text-[14px] leading-relaxed text-ink-800/90">
                        <p>Dijual iPhone 12 Pro 128GB warna Pacific Blue, kondisi pemakaian pribadi. Semua fungsi normal, tidak ada kendala sama sekali. Baterai health 89%, masih awet seharian.</p>
                        <p>Kelengkapan: Unit, dus, charger (bukan original tapi berfungsi normal), SIM ejector. Bonus softcase dan tempered glass.</p>
                        <ul class="list-disc space-y-1 pl-5">
                            <li>Facial recognition normal</li>
                            <li>Kamera depan belakang jernih</li>
                            <li>Layar original, tidak pernah ganti</li>
                            <li>Minus: sedikit baret halus di frame</li>
                        </ul>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600">#iPhone12Pro</span>
                        <span class="rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600">#PacificBlue</span>
                        <span class="rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600">#SecondMulus</span>
                    </div>
                </div>

            </section>
        </div>

        {{-- ===================== SPESIFIKASI ===================== --}}
        {{-- <section class="mt-8 rounded-2xl border border-line bg-white p-5 sm:p-6">
            <h2 class="mb-4 text-lg font-bold">Spesifikasi</h2>
            <div class="grid gap-x-8 gap-y-3 sm:grid-cols-2">
                <div class="flex items-center justify-between border-b border-line py-2.5 text-[14px]">
                    <span class="text-muted">Kondisi</span>
                    <span class="font-semibold">Bekas</span>
                </div>
                <div class="flex items-center justify-between border-b border-line py-2.5 text-[14px]">
                    <span class="text-muted">Merek</span>
                    <span class="font-semibold">Apple</span>
                </div>
                <div class="flex items-center justify-between border-b border-line py-2.5 text-[14px]">
                    <span class="text-muted">Model</span>
                    <span class="font-semibold">iPhone 12 Pro</span>
                </div>
                <div class="flex items-center justify-between border-b border-line py-2.5 text-[14px]">
                    <span class="text-muted">Penyimpanan</span>
                    <span class="font-semibold">128 GB</span>
                </div>
                <div class="flex items-center justify-between border-b border-line py-2.5 text-[14px]">
                    <span class="text-muted">Warna</span>
                    <span class="font-semibold">Pacific Blue</span>
                </div>
                <div class="flex items-center justify-between border-b border-line py-2.5 text-[14px]">
                    <span class="text-muted">Baterai Health</span>
                    <span class="font-semibold">89%</span>
                </div>
                <div class="flex items-center justify-between border-b border-line py-2.5 text-[14px]">
                    <span class="text-muted">Kelengkapan</span>
                    <span class="font-semibold">Dus + Charger</span>
                </div>
                <div class="flex items-center justify-between border-b border-line py-2.5 text-[14px]">
                    <span class="text-muted">Garansi</span>
                    <span class="font-semibold">Tidak ada</span>
                </div>
            </div>
        </section> --}}

        {{-- ===================== PRODUK SERUPA ===================== --}}
        <section class="mt-8">
            <div class="mb-4 flex items-end justify-between">
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight sm:text-xl">Produk Serupa dari Penjual Lain</h2>
                    <p class="mt-0.5 text-[13px] text-muted">Barang sejenis yang mungkin kamu suka</p>
                </div>
                <a href="#" class="hidden shrink-0 text-[13px] font-semibold text-brand-500 transition hover:text-brand-600 sm:block">
                    Lihat semua →
                </a>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4">

                <article class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                    <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-5xl">
                        📱
                        <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-brand-600 backdrop-blur">Bekas</span>
                    </div>
                    <div class="p-3">
                        <h3 class="line-clamp-2 text-[13px] font-semibold leading-snug">iPhone 13 Mini 128GB</h3>
                        <div class="mt-1 text-[15px] font-extrabold text-brand-500">Rp 7.900.000</div>
                        <div class="mt-1.5 flex items-center justify-between text-[11px] text-muted">
                            <span class="truncate">📍 Bandung</span>
                            <span class="shrink-0">⭐ 4.8</span>
                        </div>
                    </div>
                </article>

                <article class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                    <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#FFE4D3] to-[#FFC9A8] text-5xl">
                        📱
                        <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-mint backdrop-blur">Baru</span>
                    </div>
                    <div class="p-3">
                        <h3 class="line-clamp-2 text-[13px] font-semibold leading-snug">iPhone 12 64GB Garansi iBox</h3>
                        <div class="mt-1 text-[15px] font-extrabold text-brand-500">Rp 8.200.000</div>
                        <div class="mt-1.5 flex items-center justify-between text-[11px] text-muted">
                            <span class="truncate">📍 Jakarta</span>
                            <span class="shrink-0">⭐ 5.0</span>
                        </div>
                    </div>
                </article>

                <article class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                    <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-5xl">
                        📱
                        <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-brand-600 backdrop-blur">Bekas</span>
                    </div>
                    <div class="p-3">
                        <h3 class="line-clamp-2 text-[13px] font-semibold leading-snug">iPhone 12 Pro Max 256GB</h3>
                        <div class="mt-1 text-[15px] font-extrabold text-brand-500">Rp 9.500.000</div>
                        <div class="mt-1.5 flex items-center justify-between text-[11px] text-muted">
                            <span class="truncate">📍 Surabaya</span>
                            <span class="shrink-0">⭐ 4.9</span>
                        </div>
                    </div>
                </article>

                <article class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                    <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#F0D9FF] to-[#D9B8FF] text-5xl">
                        📱
                        <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-[#4F46E5] backdrop-blur">Layak</span>
                    </div>
                    <div class="p-3">
                        <h3 class="line-clamp-2 text-[13px] font-semibold leading-snug">iPhone 11 64GB Fullset</h3>
                        <div class="mt-1 text-[15px] font-extrabold text-brand-500">Rp 4.300.000</div>
                        <div class="mt-1.5 flex items-center justify-between text-[11px] text-muted">
                            <span class="truncate">📍 Yogyakarta</span>
                            <span class="shrink-0">⭐ 4.7</span>
                        </div>
                    </div>
                </article>
            </div>

            <div class="mt-5 text-center sm:hidden">
                <a href="#" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand-500">
                    Lihat semua produk →
                </a>
            </div>
        </section>

    </main>

    {{-- ===================== STICKY BAR (MOBILE) ===================== --}}
    <div class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-white/95 px-4 py-3 shadow-[0_-8px_24px_rgba(20,20,43,.06)] backdrop-blur-lg lg:hidden">
        <div class="flex items-center gap-3">
            <div class="min-w-0 flex-1">
                <div class="text-[11px] text-muted">Harga</div>
                <div class="truncate text-base font-extrabold text-brand-500">Rp 6.500.000</div>
            </div>
            <button class="grid size-11 place-items-center rounded-xl border border-line bg-white text-base transition hover:border-brand-500 hover:text-brand-500" aria-label="Wishlist">♡</button>
            <button class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-brand-500 py-3 text-[14px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:bg-brand-600">
                💬 Chat Penjual
            </button>
        </div>
    </div>

    {{-- spacer biar ga ketutup sticky bar --}}
    <div class="h-20 lg:hidden"></div>

    @include('footer')



</div>
