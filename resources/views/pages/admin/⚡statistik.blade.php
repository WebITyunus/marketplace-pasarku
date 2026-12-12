<?php

use Livewire\Component;

new class extends Component
{
            public function render(){
        return $this->view()->layout('layouts.admin');
    }
};
?>

<div>
    {{-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger --}}


    {{-- ===================== OVERLAY ===================== --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden"></div>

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
                    <span>Laporan</span>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Statistik</span>
                </div>

                <div class="ml-auto flex items-center gap-2">
                    <button class="hidden rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500 sm:inline-flex">
                        📥 Export PDF
                    </button>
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

            {{-- heading + period selector --}}
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Statistik</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Analitik performa marketplace Pasarku.</p>
                </div>

                {{-- period tabs --}}
                <div id="periodTabs" class="flex items-center gap-1 rounded-xl bg-white p-1 shadow-sm ring-1 ring-line">
                    <button data-period="7d"  class="periodTab rounded-lg bg-brand-500 px-3 py-1.5 text-[12px] font-semibold text-white transition">7 Hari</button>
                    <button data-period="30d" class="periodTab rounded-lg px-3 py-1.5 text-[12px] font-semibold text-muted transition hover:text-ink-900">30 Hari</button>
                    <button data-period="90d" class="periodTab rounded-lg px-3 py-1.5 text-[12px] font-semibold text-muted transition hover:text-ink-900">90 Hari</button>
                    <button data-period="1y"  class="periodTab rounded-lg px-3 py-1.5 text-[12px] font-semibold text-muted transition hover:text-ink-900">1 Tahun</button>
                </div>
            </div>

            {{-- ===================== KPI CARDS (6) ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">

                {{-- GMV --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Total GMV</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">Rp 2,4M</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-sm text-brand-500">💵</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 24,8%</span>
                    </div>
                </div>

                {{-- Transaksi --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Transaksi</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">1.847</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-mint/10 text-sm text-mint">🛍️</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 14,2%</span>
                    </div>
                </div>

                {{-- Toko Baru --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Toko Baru</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">124</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-info/10 text-sm text-info">🏪</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 8,7%</span>
                    </div>
                </div>

                {{-- Pengguna Aktif --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Pengguna Aktif</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">8.420</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-warn/10 text-sm text-warn">👥</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 5,2%</span>
                    </div>
                </div>

                {{-- Konversi --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Konversi</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">3,8%</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-mint/10 text-sm text-mint">🎯</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-danger/10 px-1.5 py-0.5 font-bold text-danger">▼ 0,4%</span>
                    </div>
                </div>

                {{-- Rating --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Rating Rata²</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">4,82</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#FFF3C4] text-sm text-warn">⭐</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 0,2</span>
                    </div>
                </div>
            </div>

            {{-- ===================== ROW 1: AREA CHART + DONUT ===================== --}}
            <div class="mb-4 grid gap-4 lg:grid-cols-3">

                {{-- AREA CHART: Pendapatan vs Transaksi --}}
                <div class="rounded-2xl border border-line bg-white p-5 lg:col-span-2">
                    <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold">Tren Pendapatan & Transaksi</h2>
                            <p class="mt-0.5 text-[12px] text-muted">Perbandingan GMV dan jumlah transaksi</p>
                        </div>
                        <div class="flex items-center gap-3 text-[11px]">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="size-2 rounded-full bg-brand-500"></span> GMV
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="size-2 rounded-full bg-info"></span> Transaksi
                            </span>
                        </div>
                    </div>

                    {{-- SVG area chart --}}
                    <div class="relative h-56 w-full sm:h-64">
                        <svg class="h-full w-full" viewBox="0 0 800 240" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="gmvGrad" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%"  stop-color="#FF6B35" stop-opacity="0.35" />
                                    <stop offset="100%" stop-color="#FF6B35" stop-opacity="0" />
                                </linearGradient>
                                <linearGradient id="trxGrad" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%"  stop-color="#4F46E5" stop-opacity="0.25" />
                                    <stop offset="100%" stop-color="#4F46E5" stop-opacity="0" />
                                </linearGradient>
                            </defs>

                            {{-- grid --}}
                            <g stroke="#F0E6DE" stroke-width="1">
                                <line x1="0" y1="40"  x2="800" y2="40" />
                                <line x1="0" y1="90"  x2="800" y2="90" />
                                <line x1="0" y1="140" x2="800" y2="140" />
                                <line x1="0" y1="190" x2="800" y2="190" />
                            </g>

                            {{-- area GMV --}}
                            <path d="M0 180 L100 150 L200 160 L300 100 L400 120 L500 70 L600 90 L700 50 L800 30 L800 240 L0 240 Z"
                                fill="url(#gmvGrad)" />
                            <path d="M0 180 L100 150 L200 160 L300 100 L400 120 L500 70 L600 90 L700 50 L800 30"
                                fill="none" stroke="#FF6B35" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />

                            {{-- area transaksi --}}
                            <path d="M0 200 L100 185 L200 190 L300 150 L400 165 L500 130 L600 145 L700 110 L800 95 L800 240 L0 240 Z"
                                fill="url(#trxGrad)" />
                            <path d="M0 200 L100 185 L200 190 L300 150 L400 165 L500 130 L600 145 L700 110 L800 95"
                                fill="none" stroke="#4F46E5" stroke-width="2" stroke-dasharray="4 3" stroke-linecap="round" stroke-linejoin="round" />

                            {{-- data points GMV --}}
                            <g fill="#FF6B35">
                                <circle cx="0"   cy="180" r="3" />
                                <circle cx="100" cy="150" r="3" />
                                <circle cx="200" cy="160" r="3" />
                                <circle cx="300" cy="100" r="3" />
                                <circle cx="400" cy="120" r="3" />
                                <circle cx="500" cy="70"  r="3" />
                                <circle cx="600" cy="90"  r="3" />
                                <circle cx="700" cy="50"  r="4" />
                                <circle cx="800" cy="30"  r="4" />
                            </g>
                        </svg>

                        {{-- tooltip floating (dekorasi) --}}
                        <div class="pointer-events-none absolute left-[87%] top-2 hidden -translate-x-1/2 rounded-lg bg-ink-900 px-2.5 py-1.5 text-[10.5px] font-semibold text-white shadow-lg sm:block">
                            <div class="text-mint">▲ 24,8%</div>
                            <div class="text-[9px] text-white/60">vs periode lalu</div>
                        </div>
                    </div>

                    {{-- x-axis label --}}
                    <div class="mt-2 flex justify-between text-[10px] text-muted sm:text-[11px]">
                        <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span>
                        <span>Jum</span><span>Sab</span><span>Min</span>
                    </div>
                </div>

                {{-- DONUT: Status pesanan --}}
                <div class="rounded-2xl border border-line bg-white p-5">
                    <div class="mb-4">
                        <h2 class="text-base font-bold">Status Pesanan</h2>
                        <p class="mt-0.5 text-[12px] text-muted">Distribusi seluruh pesanan</p>
                    </div>

                    {{-- donut via CSS conic-gradient --}}
                    <div class="relative mx-auto size-40 sm:size-44">
                        <div
                            class="size-full rounded-full"
                            style="background: conic-gradient(
                                #16C79A 0% 68%,
                                #4F46E5 68% 84%,
                                #F59E0B 84% 94%,
                                #EF4444 94% 100%
                            );"
                        ></div>
                        <div class="absolute inset-6 grid place-items-center rounded-full bg-white shadow-inner">
                            <div class="text-center">
                                <div class="text-2xl font-extrabold tracking-tight">1.847</div>
                                <div class="text-[10.5px] text-muted">Total</div>
                            </div>
                        </div>
                    </div>

                    {{-- legend --}}
                    <div class="mt-5 space-y-2.5 text-[12.5px]">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-2">
                                <span class="size-2.5 rounded-sm bg-mint"></span> Selesai
                            </span>
                            <span class="font-bold">68%</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-2">
                                <span class="size-2.5 rounded-sm bg-info"></span> Dikirim
                            </span>
                            <span class="font-bold">16%</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-2">
                                <span class="size-2.5 rounded-sm bg-warn"></span> Diproses
                            </span>
                            <span class="font-bold">10%</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-2">
                                <span class="size-2.5 rounded-sm bg-danger"></span> Dibatalkan
                            </span>
                            <span class="font-bold">6%</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== ROW 2: BAR CHART + GEO ===================== --}}
            <div class="mb-4 grid gap-4 lg:grid-cols-3">

                {{-- HORIZONTAL BARS: Kategori terlaris --}}
                <div class="rounded-2xl border border-line bg-white p-5 lg:col-span-2">
                    <div class="mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-bold">Kategori Terlaris</h2>
                            <p class="mt-0.5 text-[12px] text-muted">Berdasarkan jumlah transaksi</p>
                        </div>
                        <a href="/admin/categories" wire:navigate class="text-[12px] font-semibold text-brand-500 hover:text-brand-600">Lihat →</a>
                    </div>

                    <div class="space-y-3.5">
                        {{-- Elektronik --}}
                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">📱 Elektronik</span>
                                <span class="font-bold">542 <span class="font-normal text-muted">(29,3%)</span></span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-brand-400" style="width: 29.3%"></div>
                            </div>
                        </div>

                        {{-- Buku --}}
                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">📚 Buku</span>
                                <span class="font-bold">412 <span class="font-normal text-muted">(22,3%)</span></span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-brand-400" style="width: 22.3%"></div>
                            </div>
                        </div>

                        {{-- Fashion --}}
                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">👕 Fashion</span>
                                <span class="font-bold">387 <span class="font-normal text-muted">(20,9%)</span></span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-brand-400" style="width: 20.9%"></div>
                            </div>
                        </div>

                        {{-- Furnitur --}}
                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">🪑 Furnitur</span>
                                <span class="font-bold">256 <span class="font-normal text-muted">(13,9%)</span></span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-gradient-to-r from-info to-[#7C6FF5]" style="width: 13.9%"></div>
                            </div>
                        </div>

                        {{-- Kendaraan --}}
                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">🏍️ Kendaraan</span>
                                <span class="font-bold">198 <span class="font-normal text-muted">(10,7%)</span></span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-gradient-to-r from-info to-[#7C6FF5]" style="width: 10.7%"></div>
                            </div>
                        </div>

                        {{-- Lainnya --}}
                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">📦 Lainnya</span>
                                <span class="font-bold">52 <span class="font-normal text-muted">(2,9%)</span></span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-muted" style="width: 2.9%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- GEO: Top kota --}}
                <div class="rounded-2xl border border-line bg-white p-5">
                    <div class="mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-bold">Top Kota</h2>
                            <p class="mt-0.5 text-[12px] text-muted">Berdasarkan transaksi</p>
                        </div>
                        <span class="text-[11px] text-muted">🇮🇩 ID</span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between rounded-xl border border-line px-3 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="grid size-6 place-items-center rounded-md bg-brand-50 text-[11px] font-bold text-brand-600">1</span>
                                <span class="text-[12.5px] font-medium">Jakarta</span>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold">842</div>
                                <div class="text-[10px] text-muted">trx</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-line px-3 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="grid size-6 place-items-center rounded-md bg-brand-50 text-[11px] font-bold text-brand-600">2</span>
                                <span class="text-[12.5px] font-medium">Surabaya</span>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold">356</div>
                                <div class="text-[10px] text-muted">trx</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-line px-3 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="grid size-6 place-items-center rounded-md bg-brand-50 text-[11px] font-bold text-brand-600">3</span>
                                <span class="text-[12.5px] font-medium">Bandung</span>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold">287</div>
                                <div class="text-[10px] text-muted">trx</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-line px-3 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="grid size-6 place-items-center rounded-md bg-cream text-[11px] font-bold text-muted">4</span>
                                <span class="text-[12.5px] font-medium">Yogyakarta</span>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold">198</div>
                                <div class="text-[10px] text-muted">trx</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-line px-3 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="grid size-6 place-items-center rounded-md bg-cream text-[11px] font-bold text-muted">5</span>
                                <span class="text-[12.5px] font-medium">Semarang</span>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold">164</div>
                                <div class="text-[10px] text-muted">trx</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== ROW 3: LEADERBOARD + PRODUK ===================== --}}
            <div class="grid gap-4 lg:grid-cols-2">

                {{-- TOP TOKO --}}
                <div class="rounded-2xl border border-line bg-white p-5">
                    <div class="mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-bold">Top 5 Toko</h2>
                            <p class="mt-0.5 text-[12px] text-muted">Berdasarkan transaksi selesai</p>
                        </div>
                        <a href="/admin/stores" wire:navigate class="text-[12px] font-semibold text-brand-500 hover:text-brand-600">Lihat →</a>
                    </div>

                    <div class="space-y-2.5">
                        {{-- 1 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-7 shrink-0 place-items-center rounded-md bg-gradient-to-br from-[#FFE08A] to-[#FFB800] text-[11px] font-extrabold text-white shadow-sm">1</div>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-[11px] font-bold text-white">RG</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[13px] font-semibold">Rizky Gadget Store</div>
                                <div class="truncate text-[11px] text-muted">📍 Jakarta Selatan</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[13px] font-bold text-brand-500">Rp 42,5jt</div>
                                <div class="text-[10px] text-muted">342 trx</div>
                            </div>
                        </div>

                        {{-- 2 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-7 shrink-0 place-items-center rounded-md bg-gradient-to-br from-[#E0E7E9] to-[#B8C6CB] text-[11px] font-extrabold text-white shadow-sm">2</div>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-[11px] font-bold text-white">SW</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[13px] font-semibold">Siti Wulandari Fashion</div>
                                <div class="truncate text-[11px] text-muted">📍 Bandung</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[13px] font-bold text-brand-500">Rp 28,7jt</div>
                                <div class="text-[10px] text-muted">287 trx</div>
                            </div>
                        </div>

                        {{-- 3 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-7 shrink-0 place-items-center rounded-md bg-gradient-to-br from-[#F4C894] to-[#C9814A] text-[11px] font-extrabold text-white shadow-sm">3</div>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#E0F7F0] to-[#B8E8D8] text-[11px] font-bold text-white">BP</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[13px] font-semibold">Budi Furnitur Jaya</div>
                                <div class="truncate text-[11px] text-muted">📍 Surabaya</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[13px] font-bold text-brand-500">Rp 21,2jt</div>
                                <div class="text-[10px] text-muted">256 trx</div>
                            </div>
                        </div>

                        {{-- 4 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-7 shrink-0 place-items-center rounded-md bg-cream text-[11px] font-bold text-muted">4</div>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFF3C4] to-[#FFE08A] text-[11px] font-bold text-ink-900">AS</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[13px] font-semibold">Andi Sport Center</div>
                                <div class="truncate text-[11px] text-muted">📍 Jakarta Pusat</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[13px] font-bold text-brand-500">Rp 15,8jt</div>
                                <div class="text-[10px] text-muted">198 trx</div>
                            </div>
                        </div>

                        {{-- 5 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-7 shrink-0 place-items-center rounded-md bg-cream text-[11px] font-bold text-muted">5</div>
                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#F0D9FF] to-[#D9B8FF] text-[11px] font-bold text-white">FR</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[13px] font-semibold">Fajar Gaming</div>
                                <div class="truncate text-[11px] text-muted">📍 Jakarta Barat</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[13px] font-bold text-brand-500">Rp 12,4jt</div>
                                <div class="text-[10px] text-muted">167 trx</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TOP PRODUK --}}
                <div class="rounded-2xl border border-line bg-white p-5">
                    <div class="mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-bold">Top 5 Produk</h2>
                            <p class="mt-0.5 text-[12px] text-muted">Paling banyak terjual</p>
                        </div>
                        <a href="/admin/products" wire:navigate class="text-[12px] font-semibold text-brand-500 hover:text-brand-600">Lihat →</a>
                    </div>

                    <div class="space-y-2.5">
                        {{-- 1 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-lg">📱</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12.5px] font-semibold">iPhone 12 Pro 128GB</div>
                                <div class="truncate text-[11px] text-muted">Rizky Gadget Store</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 6.5jt</div>
                                <div class="text-[10px] text-muted">28 terjual</div>
                            </div>
                        </div>

                        {{-- 2 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-lg">💻</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12.5px] font-semibold">MacBook Air M1 2020</div>
                                <div class="truncate text-[11px] text-muted">Siti Wulandari Fashion</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 9.8jt</div>
                                <div class="text-[10px] text-muted">24 terjual</div>
                            </div>
                        </div>

                        {{-- 3 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#E0F7F0] to-[#B8E8D8] text-lg">👟</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12.5px] font-semibold">Nike Air Max 270</div>
                                <div class="truncate text-[11px] text-muted">Andi Sport Center</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 1.2jt</div>
                                <div class="text-[10px] text-muted">21 terjual</div>
                            </div>
                        </div>

                        {{-- 4 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFE4D3] to-[#FFC9A8] text-lg">🪑</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12.5px] font-semibold">Kursi Ergonomis Mesh</div>
                                <div class="truncate text-[11px] text-muted">Budi Furnitur Jaya</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 750rb</div>
                                <div class="text-[10px] text-muted">18 terjual</div>
                            </div>
                        </div>

                        {{-- 5 --}}
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:bg-cream/30">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#F0D9FF] to-[#D9B8FF] text-lg">🎮</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[12.5px] font-semibold">PS5 Disc Edition</div>
                                <div class="truncate text-[11px] text-muted">Fajar Gaming</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[12.5px] font-bold text-brand-500">Rp 7.2jt</div>
                                <div class="text-[10px] text-muted">15 terjual</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- info --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Info:</strong> Data diperbarui otomatis setiap 15 menit. Gunakan tombol periode di atas untuk membandingkan performa antar rentang waktu.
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


</div>
