<?php

use Livewire\Component;

new class extends Component
{
    public function render(){
        return $this->view()->layout('layouts.home');
    }
};
?>

<div>
    {{-- The whole future lies in uncertainty: live immediately. - Seneca --}}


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
{{-- ===================== HERO TOKO ===================== --}}
<section class="relative pb-6">

    {{-- Banner --}}
    <div class="relative h-40 overflow-hidden bg-gradient-to-br from-brand-500 via-brand-400 to-[#FFB085] sm:h-52">
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
    </div>

    {{-- Card Info Toko (Menumpuk di atas Banner) --}}
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="relative -mt-16 rounded-2xl border border-line bg-white p-5 shadow-[0_8px_30px_rgba(20,20,43,.06)] sm:-mt-20 sm:p-6 lg:p-8">

            {{-- Baris Atas: Identitas & Aksi --}}
            <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between lg:gap-8">

                {{-- Kiri: Logo & Info --}}
                <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:items-start sm:text-left">
                    {{-- Logo --}}
                    <div class="grid size-20 shrink-0 place-items-center rounded-2xl border-4 border-white bg-gradient-to-br from-brand-500 to-brand-400 text-2xl font-extrabold text-white shadow-md ring-1 ring-line sm:size-24">
                        RG
                    </div>

                    {{-- Detail Toko --}}
                    <div class="min-w-0 sm:pt-1">
                        <div class="flex flex-wrap items-center justify-center gap-2 sm:justify-start">
                            <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Rizky Gadget Store</h1>
                            <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2.5 py-0.5 text-[11px] font-bold text-mint">
                                <span class="grid size-3.5 place-items-center rounded-full bg-mint text-[8px] text-white">✓</span> Terverifikasi
                            </span>
                        </div>

                        {{-- Meta --}}
                        <div class="mt-2 flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5 text-[12.5px] text-muted sm:justify-start">
                            <span class="inline-flex items-center gap-1">📍 Jakarta Selatan</span>
                            <span class="hidden text-muted/40 sm:inline">•</span>
                            <span class="inline-flex items-center gap-1"><span class="text-[#FFB800]">⭐</span> 4.9 <span class="text-muted/70">(127 ulasan)</span></span>
                            <span class="hidden text-muted/40 sm:inline">•</span>
                            <span class="inline-flex items-center gap-1">📅 Bergabung Mar 2023</span>
                        </div>

                        {{-- Deskripsi Singkat --}}
                        <p class="mt-3 line-clamp-2 max-w-xl text-[13px] leading-relaxed text-muted">
                            Menjual HP, laptop, aksesoris original & second berkualitas. Melayani COD area Jakarta dan kirim ke seluruh Indonesia.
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

            {{-- Garis Pemisah --}}
            <hr class="my-5 border-line sm:my-6">

            {{-- Baris Bawah: Statistik --}}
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
            <nav class="flex gap-1 overflow-x-auto hide-scrollbar">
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
        <div class="flex gap-6">

            {{-- ===================== SIDEBAR FILTER (DESKTOP) ===================== --}}
            <aside class="hidden w-64 shrink-0 lg:block">
                <div class="sticky top-36 space-y-4">

                    {{-- Search --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                            </svg>
                            <input type="text" placeholder="Cari di toko ini…"
                                class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <h3 class="mb-3 text-[12.5px] font-bold">Kategori</h3>
                        <ul class="space-y-0.5 text-[12.5px]">
                            <li>
                                <a href="#" class="flex items-center justify-between rounded-lg bg-brand-50 px-2.5 py-2 font-semibold text-brand-600">
                                    <span>Semua Kategori</span>
                                    <span class="text-[10.5px] text-brand-400">48</span>
                                </a>
                            </li>
                            <li><a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-2 transition hover:bg-cream"><span>📱 Smartphone</span><span class="text-[10.5px] text-muted">24</span></a></li>
                            <li><a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-2 transition hover:bg-cream"><span>💻 Laptop</span><span class="text-[10.5px] text-muted">12</span></a></li>
                            <li><a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-2 transition hover:bg-cream"><span>🎧 Audio</span><span class="text-[10.5px] text-muted">8</span></a></li>
                            <li><a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-2 transition hover:bg-cream"><span>⌚ Aksesoris</span><span class="text-[10.5px] text-muted">4</span></a></li>
                        </ul>
                    </div>

                    {{-- Kondisi --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <h3 class="mb-2.5 text-[12.5px] font-bold">Kondisi</h3>
                        <div class="space-y-1">
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-1.5 text-[12.5px] transition hover:bg-cream">
                                <input type="checkbox" class="size-4 rounded border-line accent-brand-500">
                                <span>Baru</span>
                                <span class="ml-auto text-[10.5px] text-muted">12</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-1.5 text-[12.5px] transition hover:bg-cream">
                                <input type="checkbox" checked class="size-4 rounded border-line accent-brand-500">
                                <span>Bekas</span>
                                <span class="ml-auto text-[10.5px] text-muted">36</span>
                            </label>
                        </div>
                    </div>

                    {{-- Harga --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <h3 class="mb-2.5 text-[12.5px] font-bold">Harga</h3>
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[10px] font-medium text-muted">Rp</span>
                                <input type="number" placeholder="Min" class="w-full rounded-lg border border-line bg-white py-2 pl-7 pr-2 text-[11.5px] outline-none transition focus:border-brand-500">
                            </div>
                            <span class="text-muted">-</span>
                            <div class="relative flex-1">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[10px] font-medium text-muted">Rp</span>
                                <input type="number" placeholder="Max" class="w-full rounded-lg border border-line bg-white py-2 pl-7 pr-2 text-[11.5px] outline-none transition focus:border-brand-500">
                            </div>
                        </div>
                    </div>

                    {{-- Reset --}}
                    <button class="w-full rounded-lg border border-line bg-white py-2.5 text-[12.5px] font-semibold text-muted transition hover:border-brand-500 hover:text-brand-500">
                        ↺ Reset Filter
                    </button>
                </div>
            </aside>

            {{-- ===================== PRODUK AREA ===================== --}}
            <div class="min-w-0 flex-1">

                {{-- Toolbar mobile --}}
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <div class="text-[12.5px] text-muted">
                        Menampilkan <strong class="text-ink-900">48</strong> produk
                    </div>

                    <div class="flex items-center gap-2">
                        {{-- Filter mobile --}}
                        <button class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-2 text-[12px] font-semibold lg:hidden">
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

                {{-- Grid produk --}}
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">

                    {{-- Product 1 --}}
                    <a href="#" class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                        <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-5xl">
                            📱
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[9.5px] font-bold text-brand-600 backdrop-blur">Bekas</span>
                            <button class="absolute right-2.5 top-2.5 grid size-7 place-items-center rounded-full bg-white/95 text-xs text-muted backdrop-blur transition hover:text-brand-500">♡</button>
                        </div>
                        <div class="p-3">
                            <h3 class="line-clamp-2 text-[12.5px] font-semibold leading-snug">iPhone 12 Pro 128GB Fullset</h3>
                            <div class="mt-1 text-[14px] font-extrabold text-brand-500">Rp 6.500.000</div>
                            <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-muted">
                                <span class="truncate">📍 Jakarta Selatan</span>
                                <span class="shrink-0">⭐ 4.9</span>
                            </div>
                        </div>
                    </a>

                    {{-- Product 2 --}}
                    <a href="#" class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                        <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-5xl">
                            💻
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[9.5px] font-bold text-mint backdrop-blur">Baru</span>
                            <button class="absolute right-2.5 top-2.5 grid size-7 place-items-center rounded-full bg-white/95 text-xs text-muted backdrop-blur transition hover:text-brand-500">♡</button>
                        </div>
                        <div class="p-3">
                            <h3 class="line-clamp-2 text-[12.5px] font-semibold leading-snug">MacBook Air M1 2020 8/256</h3>
                            <div class="mt-1 text-[14px] font-extrabold text-brand-500">Rp 9.800.000</div>
                            <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-muted">
                                <span class="truncate">📍 Jakarta Selatan</span>
                                <span class="shrink-0">⭐ 4.9</span>
                            </div>
                        </div>
                    </a>

                    {{-- Product 3 --}}
                    <a href="#" class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                        <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#E0F7F0] to-[#B8E8D8] text-5xl">
                            🎧
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[9.5px] font-bold text-brand-600 backdrop-blur">Bekas</span>
                            <button class="absolute right-2.5 top-2.5 grid size-7 place-items-center rounded-full bg-white/95 text-xs text-muted backdrop-blur transition hover:text-brand-500">♡</button>
                        </div>
                        <div class="p-3">
                            <h3 class="line-clamp-2 text-[12.5px] font-semibold leading-snug">AirPods Pro Gen 2</h3>
                            <div class="mt-1 text-[14px] font-extrabold text-brand-500">Rp 2.800.000</div>
                            <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-muted">
                                <span class="truncate">📍 Jakarta Selatan</span>
                                <span class="shrink-0">⭐ 4.9</span>
                            </div>
                        </div>
                    </a>

                    {{-- Product 4 --}}
                    <a href="#" class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                        <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#FFF3C4] to-[#FFE08A] text-5xl">
                            ⌚
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[9.5px] font-bold text-mint backdrop-blur">Baru</span>
                            <button class="absolute right-2.5 top-2.5 grid size-7 place-items-center rounded-full bg-white/95 text-xs text-muted backdrop-blur transition hover:text-brand-500">♡</button>
                        </div>
                        <div class="p-3">
                            <h3 class="line-clamp-2 text-[12.5px] font-semibold leading-snug">Apple Watch SE 44mm</h3>
                            <div class="mt-1 text-[14px] font-extrabold text-brand-500">Rp 3.200.000</div>
                            <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-muted">
                                <span class="truncate">📍 Jakarta Selatan</span>
                                <span class="shrink-0">⭐ 4.9</span>
                            </div>
                        </div>
                    </a>

                    {{-- Product 5 --}}
                    <a href="#" class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                        <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#F0D9FF] to-[#D9B8FF] text-5xl">
                            🔌
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[9.5px] font-bold text-brand-600 backdrop-blur">Bekas</span>
                            <button class="absolute right-2.5 top-2.5 grid size-7 place-items-center rounded-full bg-white/95 text-xs text-muted backdrop-blur transition hover:text-brand-500">♡</button>
                        </div>
                        <div class="p-3">
                            <h3 class="line-clamp-2 text-[12.5px] font-semibold leading-snug">USB-C Fast Charger 65W</h3>
                            <div class="mt-1 text-[14px] font-extrabold text-brand-500">Rp 285.000</div>
                            <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-muted">
                                <span class="truncate">📍 Jakarta Selatan</span>
                                <span class="shrink-0">⭐ 4.9</span>
                            </div>
                        </div>
                    </a>

                    {{-- Product 6 --}}
                    <a href="#" class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                        <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#FFE4D3] to-[#FFC9A8] text-5xl">
                            📷
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[9.5px] font-bold text-brand-600 backdrop-blur">Bekas</span>
                            <button class="absolute right-2.5 top-2.5 grid size-7 place-items-center rounded-full bg-white/95 text-xs text-muted backdrop-blur transition hover:text-brand-500">♡</button>
                        </div>
                        <div class="p-3">
                            <h3 class="line-clamp-2 text-[12.5px] font-semibold leading-snug">Canon EOS M50 Kit</h3>
                            <div class="mt-1 text-[14px] font-extrabold text-brand-500">Rp 5.800.000</div>
                            <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-muted">
                                <span class="truncate">📍 Jakarta Selatan</span>
                                <span class="shrink-0">⭐ 4.9</span>
                            </div>
                        </div>
                    </a>

                    {{-- Product 7 --}}
                    <a href="#" class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                        <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-ink-900 to-ink-800 text-5xl">
                            🎮
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[9.5px] font-bold text-mint backdrop-blur">Baru</span>
                            <button class="absolute right-2.5 top-2.5 grid size-7 place-items-center rounded-full bg-white/95 text-xs text-muted backdrop-blur transition hover:text-brand-500">♡</button>
                        </div>
                        <div class="p-3">
                            <h3 class="line-clamp-2 text-[12.5px] font-semibold leading-snug">PS5 Disc Edition Garansi</h3>
                            <div class="mt-1 text-[14px] font-extrabold text-brand-500">Rp 7.200.000</div>
                            <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-muted">
                                <span class="truncate">📍 Jakarta Selatan</span>
                                <span class="shrink-0">⭐ 4.9</span>
                            </div>
                        </div>
                    </a>

                    {{-- Product 8 --}}
                    <a href="#" class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]">
                        <div class="relative grid aspect-square place-items-center bg-gradient-to-br from-[#FFD9C2] to-[#FF9A5C] text-5xl">
                            🏍️
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2 py-0.5 text-[9.5px] font-bold text-brand-600 backdrop-blur">Bekas</span>
                            <button class="absolute right-2.5 top-2.5 grid size-7 place-items-center rounded-full bg-white/95 text-xs text-muted backdrop-blur transition hover:text-brand-500">♡</button>
                        </div>
                        <div class="p-3">
                            <h3 class="line-clamp-2 text-[12.5px] font-semibold leading-snug">Honda Vario 150 2020</h3>
                            <div class="mt-1 text-[14px] font-extrabold text-brand-500">Rp 18.500.000</div>
                            <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-muted">
                                <span class="truncate">📍 Jakarta Selatan</span>
                                <span class="shrink-0">⭐ 4.9</span>
                            </div>
                        </div>
                    </a>

                </div>

                {{-- Pagination --}}
                <nav class="mt-6 flex items-center justify-center gap-1.5">
                    <button class="grid size-9 place-items-center rounded-lg border border-line bg-white text-[13px] text-muted transition hover:border-brand-500 hover:text-brand-500" disabled>‹</button>
                    <button class="grid size-9 place-items-center rounded-lg bg-brand-500 text-[13px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">1</button>
                    <button class="grid size-9 place-items-center rounded-lg border border-line bg-white text-[13px] transition hover:border-brand-500 hover:text-brand-500">2</button>
                    <button class="grid size-9 place-items-center rounded-lg border border-line bg-white text-[13px] transition hover:border-brand-500 hover:text-brand-500">3</button>
                    <span class="px-1 text-[13px] text-muted">…</span>
                    <button class="grid size-9 place-items-center rounded-lg border border-line bg-white text-[13px] transition hover:border-brand-500 hover:text-brand-500">12</button>
                    <button class="grid size-9 place-items-center rounded-lg border border-line bg-white text-[13px] text-muted transition hover:border-brand-500 hover:text-brand-500">›</button>
                </nav>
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

</body>
</html>


</div>
