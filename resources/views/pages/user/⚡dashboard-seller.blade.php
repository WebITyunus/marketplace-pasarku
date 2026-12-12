<?php

use Livewire\Component;

new class extends Component
{
        public function render(){
        return $this->view()->layout('layouts.user');
    }
};
?>

<div>
    {{-- No surplus words or unnecessary actions. - Marcus Aurelius --}}



    {{-- ===================== OVERLAY (MOBILE) ===================== --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden"></div>

    {{-- ===================== SIDEBAR SELLER ===================== --}}
@include('asidebar-seller')

    {{-- ===================== MAIN WRAPPER ===================== --}}
    <div class="lg:pl-64">

        {{-- ===================== TOPBAR ===================== --}}
        <header class="sticky top-0 z-30 border-b border-line bg-cream/90 backdrop-blur-lg">
            <div class="flex h-14 items-center gap-3 px-4 sm:px-6">
                <button onclick="openSidebar()" class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm lg:hidden" aria-label="Menu">☰</button>

                <div class="hidden items-center gap-2 text-[13px] text-muted sm:flex">
                    <span>Seller</span>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Dashboard</span>
                </div>

                <div class="ml-auto flex items-center gap-2">
                    <a href="/" target="_blank" class="hidden items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500 sm:inline-flex">
                        👁️ Lihat Toko
                    </a>
                    <a href="/seller/products/create" wire:navigate class="hidden rounded-lg bg-brand-500 px-3.5 py-2 text-[12.5px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:bg-brand-600 sm:inline-flex">
                        + Tambah Produk
                    </a>
                    <button class="relative grid size-9 place-items-center rounded-lg border border-line bg-white text-sm transition hover:border-brand-500" aria-label="Notifikasi">
                        🔔
                        <span class="absolute -right-1 -top-1 grid size-4 place-items-center rounded-full bg-danger text-[9px] font-bold text-white">5</span>
                    </button>
                    <div class="grid size-9 place-items-center rounded-lg bg-gradient-to-br from-ink-800 to-ink-900 text-[11px] font-bold text-white">RA</div>
                </div>
            </div>
        </header>

        {{-- ===================== CONTENT ===================== --}}
        <main class="p-4 sm:p-6">

            {{-- greeting --}}
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Halo, Rizky 👋</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Berikut ringkasan performa toko kamu hari ini.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="hidden items-center gap-1.5 rounded-full bg-mint/10 px-3 py-1.5 text-[11.5px] font-semibold text-mint sm:inline-flex">
                        <span class="size-1.5 rounded-full bg-mint"></span> Toko Aktif
                    </span>
                    <select class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[12.5px] outline-none transition focus:border-brand-500">
                        <option>7 hari terakhir</option>
                        <option>30 hari terakhir</option>
                        <option>Bulan ini</option>
                        <option>Tahun ini</option>
                    </select>
                </div>
            </div>

            {{-- ===================== ALERT: PESANAN BARU ===================== --}}
            <div class="mb-4 flex flex-wrap items-center gap-3 rounded-2xl border border-brand-100 bg-brand-50/60 p-3.5">
                <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-500 text-base text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">🛍️</div>
                <div class="min-w-0 flex-1">
                    <div class="text-[13px] font-bold text-brand-600">5 pesanan baru menunggu diproses</div>
                    <div class="text-[11.5px] text-brand-500/80">Segera proses agar pembeli puas dan rating terjaga.</div>
                </div>
                <a href="/seller/orders" wire:navigate class="shrink-0 rounded-lg bg-brand-500 px-3.5 py-2 text-[11.5px] font-semibold text-white transition hover:bg-brand-600">
                    Lihat Pesanan →
                </a>
            </div>

            {{-- ===================== STATS CARDS (4) ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">

                {{-- pendapatan --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Pendapatan</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">Rp 4,2jt</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-sm text-brand-500">💰</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 18,4%</span>
                        <span class="text-muted">vs minggu lalu</span>
                    </div>
                </div>

                {{-- pesanan --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Pesanan</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">28</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-mint/10 text-sm text-mint">🛍️</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 12,1%</span>
                        <span class="text-muted">vs minggu lalu</span>
                    </div>
                </div>

                {{-- pengunjung --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Pengunjung</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">1.284</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#EEF2FF] text-sm text-info">👁️</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 8,7%</span>
                        <span class="text-muted">vs minggu lalu</span>
                    </div>
                </div>

                {{-- rating --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Rating Toko</div>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span class="text-xl font-extrabold tracking-tight">4,9</span>
                                <span class="text-[11px] text-muted">/5</span>
                            </div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-warn/10 text-sm text-warn">⭐</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11px]">
                        <span class="text-[#FFB800]">★★★★★</span>
                        <span class="text-muted">(127 ulasan)</span>
                    </div>
                </div>
            </div>

            {{-- ===================== ROW 1: CHART + QUICK ACTIONS ===================== --}}
            <div class="mb-4 grid gap-4 lg:grid-cols-3">

                {{-- CHART --}}
                <div class="rounded-2xl border border-line bg-white p-5 lg:col-span-2">
                    <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold">Tren Pendapatan</h2>
                            <p class="mt-0.5 text-[12px] text-muted">7 hari terakhir</p>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-extrabold text-brand-500">Rp 4,2jt</div>
                            <div class="text-[11px] text-mint">▲ 18,4%</div>
                        </div>
                    </div>

                    {{-- bar chart --}}
                    <div class="flex h-44 items-end gap-2 sm:gap-3">
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/70 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 45%"></div>
                            <span class="text-[10px] text-muted">Sen</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/70 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 62%"></div>
                            <span class="text-[10px] text-muted">Sel</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/70 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 38%"></div>
                            <span class="text-[10px] text-muted">Rab</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/70 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 78%"></div>
                            <span class="text-[10px] text-muted">Kam</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/70 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 65%"></div>
                            <span class="text-[10px] text-muted">Jum</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500 to-brand-400 ring-2 ring-brand-500/20 ring-offset-2" style="height: 92%"></div>
                            <span class="text-[10px] font-bold text-brand-600">Sab</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/70 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 55%"></div>
                            <span class="text-[10px] text-muted">Min</span>
                        </div>
                    </div>
                </div>

                {{-- QUICK ACTIONS --}}
                <div class="rounded-2xl border border-line bg-white p-5">
                    <h2 class="mb-4 text-base font-bold">Aksi Cepat</h2>

                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="/seller/products/create" wire:navigate class="group flex flex-col items-center gap-2 rounded-xl border border-line p-3 text-center transition hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-sm">
                            <div class="grid size-10 place-items-center rounded-lg bg-brand-50 text-lg text-brand-500 transition group-hover:bg-brand-500 group-hover:text-white">➕</div>
                            <span class="text-[11.5px] font-semibold">Tambah Produk</span>
                        </a>
                        <a href="/seller/orders" wire:navigate class="group flex flex-col items-center gap-2 rounded-xl border border-line p-3 text-center transition hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-sm">
                            <div class="grid size-10 place-items-center rounded-lg bg-mint/10 text-lg text-mint transition group-hover:bg-mint group-hover:text-white">🛍️</div>
                            <span class="text-[11.5px] font-semibold">Proses Pesanan</span>
                        </a>
                        <a href="/seller/chats" wire:navigate class="group flex flex-col items-center gap-2 rounded-xl border border-line p-3 text-center transition hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-sm">
                            <div class="grid size-10 place-items-center rounded-lg bg-[#EEF2FF] text-lg text-info transition group-hover:bg-info group-hover:text-white">💬</div>
                            <span class="text-[11.5px] font-semibold">Balas Chat</span>
                        </a>
                        <a href="/seller/wallet" wire:navigate class="group flex flex-col items-center gap-2 rounded-xl border border-line p-3 text-center transition hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-sm">
                            <div class="grid size-10 place-items-center rounded-lg bg-warn/10 text-lg text-warn transition group-hover:bg-warn group-hover:text-white">💸</div>
                            <span class="text-[11.5px] font-semibold">Tarik Saldo</span>
                        </a>
                    </div>

                    <div class="mt-4 rounded-xl border border-line bg-cream/50 p-3">
                        <div class="flex items-center justify-between text-[11.5px]">
                            <span class="text-muted">Saldo Tersedia</span>
                            <span class="font-bold text-ink-900">Rp 1.845.000</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== ROW 2: PESANAN TERBARU + PRODUK TERLARIS ===================== --}}
            <div class="mb-4 grid gap-4 lg:grid-cols-3">

                {{-- PESANAN TERBARU --}}
                <div class="overflow-hidden rounded-2xl border border-line bg-white lg:col-span-2">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line p-4 sm:p-5">
                        <div>
                            <h2 class="text-base font-bold">Pesanan Terbaru</h2>
                            <p class="mt-0.5 text-[12px] text-muted">5 pesanan terakhir yang perlu ditindak</p>
                        </div>
                        <a href="/seller/orders" wire:navigate class="text-[12px] font-semibold text-brand-500 hover:text-brand-600">Lihat semua →</a>
                    </div>

                    <div class="divide-y divide-line">
                        {{-- order 1 --}}
                        <div class="flex items-center gap-3 p-4 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-lg">📱</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="truncate text-[12.5px] font-semibold">iPhone 12 Pro 128GB</span>
                                    <span class="rounded-full bg-warn/10 px-1.5 py-0.5 text-[9px] font-bold text-warn">BARU</span>
                                </div>
                                <div class="truncate text-[11px] text-muted">#INV-2026-11847 · Dina Maulida</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 6.500.000</div>
                                <div class="text-[10px] text-muted">5 mnt lalu</div>
                            </div>
                        </div>

                        {{-- order 2 --}}
                        <div class="flex items-center gap-3 p-4 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-lg">💻</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="truncate text-[12.5px] font-semibold">MacBook Air M1 2020</span>
                                    <span class="rounded-full bg-brand-50 px-1.5 py-0.5 text-[9px] font-bold text-brand-600">DIPROSES</span>
                                </div>
                                <div class="truncate text-[11px] text-muted">#INV-2026-11846 · Budi Prasetyo</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 9.800.000</div>
                                <div class="text-[10px] text-muted">20 mnt lalu</div>
                            </div>
                        </div>

                        {{-- order 3 --}}
                        <div class="flex items-center gap-3 p-4 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#E0F7F0] to-[#B8E8D8] text-lg">🎧</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="truncate text-[12.5px] font-semibold">AirPods Pro Gen 2</span>
                                    <span class="rounded-full bg-[#EEF2FF] px-1.5 py-0.5 text-[9px] font-bold text-info">DIKIRIM</span>
                                </div>
                                <div class="truncate text-[11px] text-muted">#INV-2026-11845 · Andi Saputra</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 2.800.000</div>
                                <div class="text-[10px] text-muted">1 jam lalu</div>
                            </div>
                        </div>

                        {{-- order 4 --}}
                        <div class="flex items-center gap-3 p-4 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFF3C4] to-[#FFE08A] text-lg">⌚</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="truncate text-[12.5px] font-semibold">Apple Watch SE 44mm</span>
                                    <span class="rounded-full bg-mint/10 px-1.5 py-0.5 text-[9px] font-bold text-mint">SELESAI</span>
                                </div>
                                <div class="truncate text-[11px] text-muted">#INV-2026-11844 · Lina Kartika</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 3.200.000</div>
                                <div class="text-[10px] text-muted">3 jam lalu</div>
                            </div>
                        </div>

                        {{-- order 5 --}}
                        <div class="flex items-center gap-3 p-4 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#F0D9FF] to-[#D9B8FF] text-lg">🔌</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="truncate text-[12.5px] font-semibold">USB-C Fast Charger 65W</span>
                                    <span class="rounded-full bg-mint/10 px-1.5 py-0.5 text-[9px] font-bold text-mint">SELESAI</span>
                                </div>
                                <div class="truncate text-[11px] text-muted">#INV-2026-11843 · Fajar R.</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 285.000</div>
                                <div class="text-[10px] text-muted">5 jam lalu</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PRODUK TERLARIS --}}
                <div class="rounded-2xl border border-line bg-white p-5">
                    <div class="mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-bold">Produk Terlaris</h2>
                            <p class="mt-0.5 text-[12px] text-muted">Bulan ini</p>
                        </div>
                        <a href="/seller/products" wire:navigate class="text-[12px] font-semibold text-brand-500 hover:text-brand-600">Semua →</a>
                    </div>

                    <div class="space-y-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="grid size-6 shrink-0 place-items-center rounded-md bg-gradient-to-br from-[#FFE08A] to-[#FFB800] text-[10px] font-extrabold text-white shadow-sm">1</span>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-base">📱</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12px] font-semibold">iPhone 12 Pro 128GB</div>
                                <div class="truncate text-[10.5px] text-muted">28 terjual</div>
                            </div>
                            <div class="text-[12px] font-bold text-brand-500">6.5jt</div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <span class="grid size-6 shrink-0 place-items-center rounded-md bg-gradient-to-br from-[#E0E7E9] to-[#B8C6CB] text-[10px] font-extrabold text-white shadow-sm">2</span>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-base">💻</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12px] font-semibold">MacBook Air M1 2020</div>
                                <div class="truncate text-[10.5px] text-muted">24 terjual</div>
                            </div>
                            <div class="text-[12px] font-bold text-brand-500">9.8jt</div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <span class="grid size-6 shrink-0 place-items-center rounded-md bg-gradient-to-br from-[#F4C894] to-[#C9814A] text-[10px] font-extrabold text-white shadow-sm">3</span>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#E0F7F0] to-[#B8E8D8] text-base">🎧</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12px] font-semibold">AirPods Pro Gen 2</div>
                                <div class="truncate text-[10.5px] text-muted">21 terjual</div>
                            </div>
                            <div class="text-[12px] font-bold text-brand-500">2.8jt</div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <span class="grid size-6 shrink-0 place-items-center rounded-md bg-cream text-[10px] font-bold text-muted">4</span>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFF3C4] to-[#FFE08A] text-base">⌚</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12px] font-semibold">Apple Watch SE 44mm</div>
                                <div class="truncate text-[10.5px] text-muted">18 terjual</div>
                            </div>
                            <div class="text-[12px] font-bold text-brand-500">3.2jt</div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <span class="grid size-6 shrink-0 place-items-center rounded-md bg-cream text-[10px] font-bold text-muted">5</span>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#F0D9FF] to-[#D9B8FF] text-base">🔌</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12px] font-semibold">USB-C Fast Charger</div>
                                <div class="truncate text-[10.5px] text-muted">15 terjual</div>
                            </div>
                            <div class="text-[12px] font-bold text-brand-500">285rb</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== ROW 3: PERFORMA TOKO ===================== --}}
            <div class="grid gap-4 lg:grid-cols-3">

                {{-- perf metric --}}
                <div class="rounded-2xl border border-line bg-white p-5 lg:col-span-2">
                    <div class="mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-bold">Performa Toko</h2>
                            <p class="mt-0.5 text-[12px] text-muted">Indikator yang mempengaruhi peringkat toko kamu</p>
                        </div>
                        <span class="rounded-full bg-mint/10 px-2.5 py-1 text-[10.5px] font-bold text-mint">SEHAT</span>
                    </div>

                    <div class="space-y-3.5">
                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <span>⚡</span> Kecepatan Respon
                                </span>
                                <span class="font-bold text-mint">98%</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-mint" style="width: 98%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <span>📦</span> Pengiriman Tepat Waktu
                                </span>
                                <span class="font-bold text-mint">94%</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-mint" style="width: 94%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <span>💬</span> Rating Ulasan
                                </span>
                                <span class="font-bold text-mint">4,9/5</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-mint" style="width: 98%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <span>❌</span> Pembatalan Pesanan
                                </span>
                                <span class="font-bold text-warn">2,1%</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-warn" style="width: 8%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center gap-2 rounded-xl bg-mint/5 p-3 text-[11.5px] text-mint">
                        <span class="text-sm">💡</span>
                        <span>Performa toko kamu sudah bagus! Pertahankan respon cepat dan pengiriman tepat waktu.</span>
                    </div>
                </div>

                {{-- langganan --}}
                <div class="rounded-2xl border border-line bg-gradient-to-br from-ink-900 to-ink-800 p-5 text-white">
                    <div class="mb-4 flex items-center justify-between">
                        <span class="rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-bold text-brand-400 backdrop-blur">LANGGANAN</span>
                        <span class="rounded-full bg-mint/20 px-2 py-0.5 text-[10px] font-bold text-mint">AKTIF</span>
                    </div>

                    <h3 class="text-[15px] font-bold">Paket Bulanan</h3>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span class="text-sm font-bold">Rp</span>
                        <span class="text-2xl font-extrabold">15.000</span>
                        <span class="text-sm text-[#A0A0B8]">/bulan</span>
                    </div>

                    <div class="mt-3 rounded-lg bg-white/5 p-2.5 backdrop-blur">
                        <div class="flex items-center justify-between text-[11.5px]">
                            <span class="text-[#A0A0B8]">Aktif sampai</span>
                            <span class="font-semibold text-white">21 Des 2026</span>
                        </div>
                        <div class="mt-1.5 h-1 overflow-hidden rounded-full bg-white/10">
                            <div class="h-full rounded-full bg-brand-400" style="width: 68%"></div>
                        </div>
                        <div class="mt-1 text-[10px] text-[#A0A0B8]">30 hari lagi</div>
                    </div>

                    <a href="/seller/subscription" wire:navigate class="mt-3 flex items-center justify-center gap-1.5 rounded-lg bg-brand-500 py-2.5 text-[12px] font-semibold text-white transition hover:bg-brand-600">
                        Perpanjang Sekarang →
                    </a>
                </div>
            </div>

            {{-- tips --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">💡</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Tips:</strong> Tambahkan minimal 5 produk baru setiap minggu untuk meningkatkan visibilitas toko di pencarian. Foto produk yang cerah & jelas bisa naikkan konversi sampai 30%.
                </div>
            </div>

        </main>

        {{-- ===================== FOOTER ===================== --}}
        <footer class="mt-6 border-t border-line bg-white py-4">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 text-[12px] text-muted sm:px-6">
                <span>© 2026 Pasarku Seller. All rights reserved.</span>
                <div class="flex gap-5">
                    <a href="#" class="transition hover:text-brand-500">Bantuan</a>
                    <a href="#" class="transition hover:text-brand-500">Syarat</a>
                    <a href="#" class="transition hover:text-brand-500">Privasi</a>
                </div>
            </div>
        </footer>

    </div>

</div>
