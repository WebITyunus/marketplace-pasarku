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
    {{-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius --}}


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
                </div>

                <div class="ml-auto flex items-center gap-2">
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
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Laporan</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Analisis keuangan dan operasional marketplace.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="hidden rounded-lg border border-line bg-white px-3.5 py-2 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500 sm:inline-flex">
                        🖨️ Print
                    </button>
                    <button class="hidden rounded-lg border border-line bg-white px-3.5 py-2 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500 sm:inline-flex">
                        📄 PDF
                    </button>
                    <button class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-[12.5px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
                        📊 Export Excel
                    </button>
                </div>
            </div>

            {{-- ===================== TIPE LAPORAN TABS ===================== --}}
            <div class="mb-4 overflow-x-auto rounded-2xl border border-line bg-white p-1.5">
                <div class="flex min-w-max items-center gap-1">
                    <button data-report="sales" class="reportTab flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-[13px] font-semibold text-white shadow-[0_4px_14px_rgba(255,107,53,.25)] transition">
                        <span class="text-sm">🛍️</span> Penjualan
                    </button>
                    <button data-report="revenue" class="reportTab flex items-center gap-2 rounded-lg px-4 py-2.5 text-[13px] font-semibold text-muted transition hover:text-ink-900">
                        <span class="text-sm">💰</span> Pendapatan
                    </button>
                    <button data-report="stores" class="reportTab flex items-center gap-2 rounded-lg px-4 py-2.5 text-[13px] font-semibold text-muted transition hover:text-ink-900">
                        <span class="text-sm">🏪</span> Toko
                    </button>
                    <button data-report="users" class="reportTab flex items-center gap-2 rounded-lg px-4 py-2.5 text-[13px] font-semibold text-muted transition hover:text-ink-900">
                        <span class="text-sm">👥</span> Pengguna
                    </button>
                    <button data-report="products" class="reportTab flex items-center gap-2 rounded-lg px-4 py-2.5 text-[13px] font-semibold text-muted transition hover:text-ink-900">
                        <span class="text-sm">📦</span> Produk
                    </button>
                </div>
            </div>

            {{-- ===================== FILTER PERIODE ===================== --}}
            <div class="mb-4 rounded-2xl border border-line bg-white p-3 sm:p-4">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto_auto]">

                    {{-- tanggal mulai --}}
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-muted">Dari Tanggal</label>
                        <input type="date" value="2026-01-01"
                            class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                    </div>

                    {{-- tanggal akhir --}}
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-muted">Sampai Tanggal</label>
                        <input type="date" value="2026-11-21"
                            class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                    </div>

                    {{-- quick period --}}
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-muted">Periode Cepat</label>
                        <select class="w-full rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option>Custom</option>
                            <option>Hari Ini</option>
                            <option>7 Hari Terakhir</option>
                            <option>Bulan Ini</option>
                            <option>Bulan Lalu</option>
                            <option>Tahun Ini</option>
                        </select>
                    </div>

                    {{-- apply --}}
                    <div class="flex items-end gap-2">
                        <button class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-brand-600 sm:flex-none">
                            Terapkan
                        </button>
                        <button class="grid place-items-center rounded-lg border border-line px-3 py-2 text-[13px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500" title="Reset">
                            ↺
                        </button>
                    </div>
                </div>

                <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[11.5px] text-muted">
                    <span>Periode aktif:</span>
                    <span class="rounded-full bg-brand-50 px-2 py-0.5 font-semibold text-brand-600">1 Jan 2026 – 21 Nov 2026</span>
                    <span>·</span>
                    <span>325 hari</span>
                </div>
            </div>

            {{-- ===================== KPI RINGKASAN ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Total GMV</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">Rp 2,48M</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-sm text-brand-500">💵</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 24,8%</span>
                        <span class="text-muted">vs periode sebelumnya</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Pendapatan Platform</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight text-mint">Rp 372jt</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-mint/10 text-sm text-mint">💰</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 12,4%</span>
                        <span class="text-muted">vs periode sebelumnya</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Disbursement</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight text-info">Rp 2,10M</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#EEF2FF] text-sm text-info">🏦</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 22,7%</span>
                        <span class="text-muted">vs periode sebelumnya</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0">
                            <div class="truncate text-[11.5px] font-medium text-muted">Total Transaksi</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">18.427</div>
                        </div>
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-warn/10 text-sm text-warn">🛍️</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 14,2%</span>
                        <span class="text-muted">vs periode sebelumnya</span>
                    </div>
                </div>
            </div>

            {{-- ===================== CHART + BREAKDOWN ===================== --}}
            <div class="mb-4 grid gap-4 lg:grid-cols-3">

                {{-- chart area / bar --}}
                <div class="rounded-2xl border border-line bg-white p-5 lg:col-span-2">
                    <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold">Tren Bulanan</h2>
                            <p class="mt-0.5 text-[12px] text-muted">GMV & pendapatan platform per bulan</p>
                        </div>
                        <div class="flex items-center gap-3 text-[11px]">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="size-2 rounded-full bg-brand-500"></span> GMV
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="size-2 rounded-full bg-mint"></span> Pendapatan
                            </span>
                        </div>
                    </div>

                    {{-- bar chart SVG --}}
                    <div class="relative h-56 w-full sm:h-64">
                        <svg class="h-full w-full" viewBox="0 0 800 240" preserveAspectRatio="none">
                            {{-- grid --}}
                            <g stroke="#F0E6DE" stroke-width="1">
                                <line x1="0" y1="40"  x2="800" y2="40" />
                                <line x1="0" y1="100" x2="800" y2="100" />
                                <line x1="0" y1="160" x2="800" y2="160" />
                                <line x1="0" y1="220" x2="800" y2="220" />
                            </g>

                            {{-- GMV bars (orange) --}}
                            <g fill="#FF6B35" opacity="0.9">
                                <rect x="20"  y="120" width="28" height="100" rx="4" />
                                <rect x="90"  y="90"  width="28" height="130" rx="4" />
                                <rect x="160" y="100" width="28" height="120" rx="4" />
                                <rect x="230" y="60"  width="28" height="160" rx="4" />
                                <rect x="300" y="80"  width="28" height="140" rx="4" />
                                <rect x="370" y="50"  width="28" height="170" rx="4" />
                                <rect x="440" y="70"  width="28" height="150" rx="4" />
                                <rect x="510" y="40"  width="28" height="180" rx="4" />
                                <rect x="580" y="55"  width="28" height="165" rx="4" />
                                <rect x="650" y="30"  width="28" height="190" rx="4" />
                                <rect x="720" y="20"  width="28" height="200" rx="4" />
                            </g>

                            {{-- Platform revenue bars (mint) stacked at bottom --}}
                            <g fill="#16C79A">
                                <rect x="20"  y="200" width="28" height="20" rx="4" />
                                <rect x="90"  y="185" width="28" height="35" rx="4" />
                                <rect x="160" y="192" width="28" height="28" rx="4" />
                                <rect x="230" y="170" width="28" height="50" rx="4" />
                                <rect x="300" y="182" width="28" height="38" rx="4" />
                                <rect x="370" y="160" width="28" height="60" rx="4" />
                                <rect x="440" y="172" width="28" height="48" rx="4" />
                                <rect x="510" y="155" width="28" height="65" rx="4" />
                                <rect x="580" y="162" width="28" height="58" rx="4" />
                                <rect x="650" y="142" width="28" height="78" rx="4" />
                                <rect x="720" y="130" width="28" height="90" rx="4" />
                            </g>
                        </svg>
                    </div>

                    {{-- x labels --}}
                    <div class="mt-2 grid grid-cols-11 text-center text-[10px] text-muted sm:text-[11px]">
                        <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span>
                        <span>Mei</span><span>Jun</span><span>Jul</span><span>Ags</span>
                        <span>Sep</span><span>Okt</span><span>Nov</span>
                    </div>
                </div>

                {{-- breakdown sumber pendapatan --}}
                <div class="rounded-2xl border border-line bg-white p-5">
                    <div class="mb-4">
                        <h2 class="text-base font-bold">Sumber Pendapatan</h2>
                        <p class="mt-0.5 text-[12px] text-muted">Komposisi Rp 372jt</p>
                    </div>

                    {{-- stacked bar --}}
                    <div class="mb-4 flex h-3 overflow-hidden rounded-full">
                        <div class="bg-brand-500" style="width: 68%"></div>
                        <div class="bg-info" style="width: 18%"></div>
                        <div class="bg-mint" style="width: 9%"></div>
                        <div class="bg-warn" style="width: 5%"></div>
                    </div>

                    <div class="space-y-3 text-[12.5px]">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="size-2.5 rounded-sm bg-brand-500"></span>
                                <span>Sewa langganan</span>
                            </div>
                            <div class="text-right">
                                <div class="font-bold">Rp 252,9jt</div>
                                <div class="text-[10.5px] text-muted">68%</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="size-2.5 rounded-sm bg-info"></span>
                                <span>Komisi transaksi</span>
                            </div>
                            <div class="text-right">
                                <div class="font-bold">Rp 67,0jt</div>
                                <div class="text-[10.5px] text-muted">18%</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="size-2.5 rounded-sm bg-mint"></span>
                                <span>Iklan / promosi</span>
                            </div>
                            <div class="text-right">
                                <div class="font-bold">Rp 33,5jt</div>
                                <div class="text-[10.5px] text-muted">9%</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="size-2.5 rounded-sm bg-warn"></span>
                                <span>Lainnya</span>
                            </div>
                            <div class="text-right">
                                <div class="font-bold">Rp 18,6jt</div>
                                <div class="text-[10.5px] text-muted">5%</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-line pt-3">
                        <div class="flex items-center justify-between text-[12.5px]">
                            <span class="font-semibold">Total</span>
                            <span class="font-extrabold text-brand-500">Rp 372jt</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== TABEL DETAIL TRANSAKSI ===================== --}}
            <div class="rounded-2xl border border-line bg-white">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-4 sm:p-5">
                    <div>
                        <h2 class="text-base font-bold">Detail Transaksi</h2>
                        <p class="mt-0.5 text-[12px] text-muted">18.427 transaksi pada periode ini</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <select class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[12px] outline-none transition focus:border-brand-500">
                            <option>Semua Metode</option>
                            <option>Transfer</option>
                            <option>E-Wallet</option>
                            <option>QRIS</option>
                            <option>COD</option>
                        </select>
                        <select class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[12px] outline-none transition focus:border-brand-500">
                            <option>Semua Status</option>
                            <option>Selesai</option>
                            <option>Dikirim</option>
                            <option>Diproses</option>
                            <option>Dibatalkan</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-line bg-cream/50">
                            <tr class="text-[11.5px] font-bold uppercase tracking-wider text-muted">
                                <th class="px-3 py-3 sm:px-4">Tanggal</th>
                                <th class="px-3 py-3">Invoice</th>
                                <th class="px-3 py-3">Penjual</th>
                                <th class="px-3 py-3">Pembeli</th>
                                <th class="hidden px-3 py-3 lg:table-cell">Metode</th>
                                <th class="px-3 py-3 text-right">GMV</th>
                                <th class="px-3 py-3 text-right">Komisi</th>
                                <th class="px-3 py-3 text-right">Disbursement</th>
                                <th class="hidden px-3 py-3 md:table-cell">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">

                            {{-- row 1 --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <div class="text-[12.5px] font-medium">21 Nov 2026</div>
                                    <div class="text-[11px] text-muted">14:32 WIB</div>
                                </td>
                                <td class="px-3 py-3">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11847</a>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-7 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-[9px] font-bold text-white">RG</div>
                                        <span class="truncate text-[12px] font-medium">Rizky Gadget</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="truncate text-[12px]">Dina Maulida</span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] lg:table-cell">
                                    <span class="inline-flex items-center gap-1">🏦 Transfer</span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold">Rp 6.500.000</td>
                                <td class="px-3 py-3 text-right text-[12px] text-info">Rp 195.000</td>
                                <td class="px-3 py-3 text-right text-[12px] text-mint">Rp 6.305.000</td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10.5px] font-bold text-mint">Selesai</span>
                                </td>
                            </tr>

                            {{-- row 2 --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <div class="text-[12.5px] font-medium">21 Nov 2026</div>
                                    <div class="text-[11px] text-muted">13:08 WIB</div>
                                </td>
                                <td class="px-3 py-3">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11846</a>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-7 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-[9px] font-bold text-white">SW</div>
                                        <span class="truncate text-[12px] font-medium">Siti Wulandari</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="truncate text-[12px]">Budi Prasetyo</span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] lg:table-cell">
                                    <span class="inline-flex items-center gap-1">📱 E-Wallet</span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold">Rp 1.500.000</td>
                                <td class="px-3 py-3 text-right text-[12px] text-info">Rp 45.000</td>
                                <td class="px-3 py-3 text-right text-[12px] text-mint">Rp 1.455.000</td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-info/10 px-2 py-0.5 text-[10.5px] font-bold text-info">Dikirim</span>
                                </td>
                            </tr>

                            {{-- row 3 --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <div class="text-[12.5px] font-medium">21 Nov 2026</div>
                                    <div class="text-[11px] text-muted">11:42 WIB</div>
                                </td>
                                <td class="px-3 py-3">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11845</a>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-7 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#E0F7F0] to-[#B8E8D8] text-[9px] font-bold text-white">BP</div>
                                        <span class="truncate text-[12px] font-medium">Budi Furnitur</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="truncate text-[12px]">Fajar Ramadhan</span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] lg:table-cell">
                                    <span class="inline-flex items-center gap-1">📷 QRIS</span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold">Rp 7.200.000</td>
                                <td class="px-3 py-3 text-right text-[12px] text-info">Rp 216.000</td>
                                <td class="px-3 py-3 text-right text-[12px] text-mint">Rp 6.984.000</td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-warn/10 px-2 py-0.5 text-[10.5px] font-bold text-warn">Diproses</span>
                                </td>
                            </tr>

                            {{-- row 4 --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <div class="text-[12.5px] font-medium">20 Nov 2026</div>
                                    <div class="text-[11px] text-muted">19:15 WIB</div>
                                </td>
                                <td class="px-3 py-3">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11844</a>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-7 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#FFF3C4] to-[#FFE08A] text-[9px] font-bold text-ink-900">AS</div>
                                        <span class="truncate text-[12px] font-medium">Andi Sport</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="truncate text-[12px]">Lina Kartika</span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] lg:table-cell">
                                    <span class="inline-flex items-center gap-1">🏦 Transfer</span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold">Rp 850.000</td>
                                <td class="px-3 py-3 text-right text-[12px] text-info">Rp 25.500</td>
                                <td class="px-3 py-3 text-right text-[12px] text-mint">Rp 824.500</td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10.5px] font-bold text-mint">Selesai</span>
                                </td>
                            </tr>

                            {{-- row 5 --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <div class="text-[12.5px] font-medium">20 Nov 2026</div>
                                    <div class="text-[11px] text-muted">16:23 WIB</div>
                                </td>
                                <td class="px-3 py-3">
                                    <a href="#" class="font-mono text-[12px] font-bold text-muted line-through hover:text-brand-600">#INV-2026-11843</a>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-7 shrink-0 place-items-center rounded-full bg-muted/20 text-[9px] font-bold text-muted">RK</div>
                                        <span class="truncate text-[12px] font-medium text-muted line-through">Rina Koleksi</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="truncate text-[12px] text-muted line-through">Adi Pratama</span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">
                                    <span class="inline-flex items-center gap-1">🏦 Transfer</span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold text-muted line-through">Rp 450.000</td>
                                <td class="px-3 py-3 text-right text-[12px] text-muted">—</td>
                                <td class="px-3 py-3 text-right text-[12px] text-muted">—</td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-danger/10 px-2 py-0.5 text-[10.5px] font-bold text-danger">Dibatalkan</span>
                                </td>
                            </tr>

                        </tbody>

                        {{-- footer totals --}}
                        <tfoot class="border-t-2 border-line bg-cream/50">
                            <tr class="text-[12.5px] font-bold">
                                <td colspan="5" class="px-3 py-3 text-right sm:px-4">Total Halaman Ini</td>
                                <td class="px-3 py-3 text-right text-brand-500">Rp 16.500.000</td>
                                <td class="px-3 py-3 text-right text-info">Rp 481.500</td>
                                <td class="px-3 py-3 text-right text-mint">Rp 15.568.500</td>
                                <td class="hidden px-3 py-3 md:table-cell"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- pagination --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-4 py-3">
                    <div class="text-[12px] text-muted">
                        Menampilkan <strong class="text-ink-900">1–5</strong> dari <strong class="text-ink-900">18.427</strong>
                    </div>
                    <div class="flex items-center gap-1">
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500" disabled>‹</button>
                        <button class="grid size-8 place-items-center rounded-lg bg-brand-500 text-[12px] font-bold text-white">1</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">2</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">3</button>
                        <span class="px-1 text-[12px] text-muted">…</span>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">3.685</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">›</button>
                    </div>
                </div>
            </div>

            {{-- info --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Info:</strong> Laporan dapat di-export ke Excel/PDF. Data disinkronkan setiap 15 menit. Untuk laporan lebih dari 90 hari, proses export membutuhkan waktu lebih lama.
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
