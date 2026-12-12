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
    {{-- I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison --}}


    {{-- ===================== OVERLAY (MOBILE) ===================== --}}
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
                    <span class="font-semibold text-ink-900">Pesanan</span>
                </div>

                <div class="ml-auto hidden md:block">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" placeholder="Cari invoice, pembeli, toko…"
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
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Semua Pesanan</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Pantau dan kelola semua transaksi yang terjadi di Pasarku.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                        📥 Export CSV
                    </button>
                    <select class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] font-medium outline-none transition focus:border-brand-500">
                        <option>7 hari terakhir</option>
                        <option>30 hari terakhir</option>
                        <option>Bulan ini</option>
                        <option>Tahun ini</option>
                    </select>
                </div>
            </div>

            {{-- ===================== SUMMARY CARDS ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Pesanan</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">1.847</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">🛍️</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 14,2%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Perlu Diproses</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-warn">24</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-warn/10 text-base text-warn">⏳</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-warn/10 px-1.5 py-0.5 font-bold text-warn">8 baru</span>
                        <span class="text-muted">hari ini</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Dalam Pengiriman</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-info">67</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-[#EEF2FF] text-base text-info">🚚</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-info/10 px-1.5 py-0.5 font-bold text-info">▲ 3,1%</span>
                        <span class="text-muted">vs kemarin</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Pendapatan Bulan Ini</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-mint">Rp 28,6jt</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">💰</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 22,5%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>
            </div>

            {{-- ===================== FILTER BAR ===================== --}}
            <div class="mb-4 rounded-2xl border border-line bg-white p-3 sm:p-4">
                <form action="#" method="GET">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto_auto_auto]">

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                            </svg>
                            <input type="text" name="q" placeholder="Cari invoice, pembeli, atau toko…"
                                class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        </div>

                        <select name="status" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Status</option>
                            <option value="pending">Menunggu Bayar</option>
                            <option value="paid">Sudah Dibayar</option>
                            <option value="processing">Diproses</option>
                            <option value="shipped">Dikirim</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>

                        <select name="payment" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Metode Bayar</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="ewallet">E-Wallet</option>
                            <option value="qris">QRIS</option>
                            <option value="cod">COD</option>
                        </select>

                        <select name="sort" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option>Terbaru</option>
                            <option>Terlama</option>
                            <option>Nominal Tertinggi</option>
                            <option>Nominal Terendah</option>
                        </select>

                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-brand-600 sm:flex-none">
                                Terapkan
                            </button>
                            <a href="#" class="grid place-items-center rounded-lg border border-line px-3 py-2 text-[13px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ===================== BULK ACTION + COUNT ===================== --}}
            <div class="mb-3 flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2 text-[12.5px] text-muted">
                    <span>Menampilkan</span>
                    <strong class="font-bold text-ink-900">1–10</strong>
                    <span>dari</span>
                    <strong class="font-bold text-ink-900">1.847</strong>
                    <span>pesanan</span>
                </div>

                <div id="bulkActions" class="ml-auto hidden items-center gap-2">
                    <span class="text-[12.5px] font-semibold text-ink-900"><span id="selectedCount">0</span> dipilih</span>
                    <button class="rounded-lg bg-brand-500 px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-brand-600">📦 Tandai Diproses</button>
                    <button class="rounded-lg bg-info px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-info/90">🚚 Tandai Dikirim</button>
                    <button class="rounded-lg bg-danger px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-danger/90">✕ Batalkan</button>
                </div>
            </div>

            {{-- ===================== TABLE ===================== --}}
            <div class="overflow-hidden rounded-2xl border border-line bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-line bg-cream/50">
                            <tr class="text-[11.5px] font-bold uppercase tracking-wider text-muted">
                                <th class="w-10 px-3 py-3 sm:px-4">
                                    <input type="checkbox" id="selectAll" class="size-4 rounded border-line accent-brand-500">
                                </th>
                                <th class="px-3 py-3 sm:px-4">Invoice</th>
                                <th class="px-3 py-3">Pembeli</th>
                                <th class="hidden px-3 py-3 md:table-cell">Toko</th>
                                <th class="hidden px-3 py-3 lg:table-cell">Metode</th>
                                <th class="px-3 py-3 text-right">Total</th>
                                <th class="px-3 py-3">Status</th>
                                <th class="hidden px-3 py-3 lg:table-cell">Tanggal</th>
                                <th class="px-3 py-3 text-right sm:px-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-line">

                            {{-- ROW 1: pending payment --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11847</a>
                                    <div class="text-[11px] text-muted">1 produk</div>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-[10px] font-bold text-white">DM</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-medium">Dina Maulida</div>
                                            <div class="truncate text-[11px] text-muted">dina.m@email.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <a href="#" class="text-[12px] font-medium text-brand-500 hover:text-brand-600">Rizky Gadget Store</a>
                                </td>
                                <td class="hidden px-3 py-3 lg:table-cell">
                                    <span class="inline-flex items-center gap-1 text-[12px]">
                                        🏦 Transfer
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold text-ink-900">Rp 6.500.000</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-warn/10 px-2 py-0.5 text-[10.5px] font-bold text-warn">
                                        <span class="size-1.5 rounded-full bg-warn"></span> Menunggu
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">5 mnt lalu</td>
                                <td class="px-3 py-3 text-right sm:px-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Hubungi">💬</button>
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-danger hover:text-danger" title="Batalkan">✕</button>
                                    </div>
                                </td>
                            </tr>

                            {{-- ROW 2: paid --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11846</a>
                                    <div class="text-[11px] text-muted">2 produk</div>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-[10px] font-bold text-white">BP</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-medium">Budi Prasetyo</div>
                                            <div class="truncate text-[11px] text-muted">budi.p@email.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <a href="#" class="text-[12px] font-medium text-brand-500 hover:text-brand-600">Budi Furnitur Jaya</a>
                                </td>
                                <td class="hidden px-3 py-3 lg:table-cell">
                                    <span class="inline-flex items-center gap-1 text-[12px]">
                                        📱 E-Wallet
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold text-ink-900">Rp 1.500.000</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2 py-0.5 text-[10.5px] font-bold text-brand-600">
                                        <span class="size-1.5 rounded-full bg-brand-500"></span> Dibayar
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">20 mnt lalu</td>
                                <td class="px-3 py-3 text-right sm:px-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                        <button class="rounded-md bg-info/10 px-2 py-1 text-[11px] font-semibold text-info transition hover:bg-info hover:text-white">📦 Proses</button>
                                    </div>
                                </td>
                            </tr>

                            {{-- ROW 3: processing --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11845</a>
                                    <div class="text-[11px] text-muted">1 produk</div>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#E0F7F0] to-[#B8E8D8] text-[10px] font-bold text-white">FR</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-medium">Fajar Ramadhan</div>
                                            <div class="truncate text-[11px] text-muted">fajar.r@email.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <a href="#" class="text-[12px] font-medium text-brand-500 hover:text-brand-600">Fajar Gaming</a>
                                </td>
                                <td class="hidden px-3 py-3 lg:table-cell">
                                    <span class="inline-flex items-center gap-1 text-[12px]">
                                        📷 QRIS
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold text-ink-900">Rp 7.200.000</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-info/10 px-2 py-0.5 text-[10.5px] font-bold text-info">
                                        <span class="size-1.5 rounded-full bg-info"></span> Diproses
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">1 jam lalu</td>
                                <td class="px-3 py-3 text-right sm:px-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                        <button class="rounded-md bg-brand-500/10 px-2 py-1 text-[11px] font-semibold text-brand-600 transition hover:bg-brand-500 hover:text-white">🚚 Kirim</button>
                                    </div>
                                </td>
                            </tr>

                            {{-- ROW 4: shipped --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11844</a>
                                    <div class="text-[11px] text-muted">3 produk</div>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#F0D9FF] to-[#D9B8FF] text-[10px] font-bold text-white">LK</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-medium">Lina Kartika</div>
                                            <div class="truncate text-[11px] text-muted">lina.k@email.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <a href="#" class="text-[12px] font-medium text-brand-500 hover:text-brand-600">Siti Wulandari Fashion</a>
                                </td>
                                <td class="hidden px-3 py-3 lg:table-cell">
                                    <span class="inline-flex items-center gap-1 text-[12px]">
                                        🏦 Transfer
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold text-ink-900">Rp 850.000</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#EEF2FF] px-2 py-0.5 text-[10.5px] font-bold text-info">
                                        <span class="size-1.5 rounded-full bg-info"></span> Dikirim
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">3 jam lalu</td>
                                <td class="px-3 py-3 text-right sm:px-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Lacak">📍</button>
                                    </div>
                                </td>
                            </tr>

                            {{-- ROW 5: completed --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11843</a>
                                    <div class="text-[11px] text-muted">1 produk</div>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#FFF3C4] to-[#FFE08A] text-[10px] font-bold text-ink-900">AS</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-medium">Andi Saputra</div>
                                            <div class="truncate text-[11px] text-muted">andi.s@email.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <a href="#" class="text-[12px] font-medium text-brand-500 hover:text-brand-600">Andi Sport Center</a>
                                </td>
                                <td class="hidden px-3 py-3 lg:table-cell">
                                    <span class="inline-flex items-center gap-1 text-[12px]">
                                        💵 COD
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold text-ink-900">Rp 1.200.000</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10.5px] font-bold text-mint">
                                        <span class="size-1.5 rounded-full bg-mint"></span> Selesai
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">1 hari lalu</td>
                                <td class="px-3 py-3 text-right sm:px-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Invoice">🧾</button>
                                    </div>
                                </td>
                            </tr>

                            {{-- ROW 6: cancelled --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <a href="#" class="font-mono text-[12px] font-bold text-muted line-through hover:text-brand-600">#INV-2026-11842</a>
                                    <div class="text-[11px] text-muted">Alasan: timeout pembayaran</div>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-8 shrink-0 place-items-center rounded-full bg-muted/20 text-[10px] font-bold text-muted">RK</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-medium text-muted line-through">Rina Kusuma</div>
                                            <div class="truncate text-[11px] text-muted">rina.k@email.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <a href="#" class="text-[12px] font-medium text-brand-500 hover:text-brand-600">Rizky Gadget Store</a>
                                </td>
                                <td class="hidden px-3 py-3 lg:table-cell">
                                    <span class="inline-flex items-center gap-1 text-[12px]">
                                        🏦 Transfer
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold text-muted line-through">Rp 450.000</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-danger/10 px-2 py-0.5 text-[10.5px] font-bold text-danger">
                                        <span class="size-1.5 rounded-full bg-danger"></span> Dibatalkan
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">2 hari lalu</td>
                                <td class="px-3 py-3 text-right sm:px-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-danger hover:text-danger" title="Hapus">🗑</button>
                                    </div>
                                </td>
                            </tr>

                            {{-- ROW 7: paid waiting process --}}
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <a href="#" class="font-mono text-[12px] font-bold text-brand-500 hover:text-brand-600">#INV-2026-11841</a>
                                    <div class="text-[11px] text-muted">1 produk</div>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="grid size-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-[10px] font-bold text-white">RA</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-medium">Rizky Ananda</div>
                                            <div class="truncate text-[11px] text-muted">rizky.a@email.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <a href="#" class="text-[12px] font-medium text-brand-500 hover:text-brand-600">Adi Perkakas</a>
                                </td>
                                <td class="hidden px-3 py-3 lg:table-cell">
                                    <span class="inline-flex items-center gap-1 text-[12px]">
                                        📱 E-Wallet
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right text-[12.5px] font-bold text-ink-900">Rp 950.000</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2 py-0.5 text-[10.5px] font-bold text-brand-600">
                                        <span class="size-1.5 rounded-full bg-brand-500"></span> Dibayar
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">2 hari lalu</td>
                                <td class="px-3 py-3 text-right sm:px-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                        <button class="rounded-md bg-info/10 px-2 py-1 text-[11px] font-semibold text-info transition hover:bg-info hover:text-white">📦 Proses</button>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                {{-- ===================== PAGINATION ===================== --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-4 py-3">
                    <div class="text-[12px] text-muted">
                        Halaman <strong class="text-ink-900">1</strong> dari <strong class="text-ink-900">185</strong>
                    </div>
                    <nav class="flex items-center gap-1" aria-label="Pagination">
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500" disabled>‹</button>
                        <button class="grid size-8 place-items-center rounded-lg bg-brand-500 text-[12px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">1</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">2</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">3</button>
                        <span class="px-1 text-[12px] text-muted">…</span>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">185</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">›</button>
                    </nav>
                </div>
            </div>

            {{-- info tambahan --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Tips:</strong> Gunakan bulk action untuk memperbarui status banyak pesanan sekaligus. Pesanan dengan status <em>Menunggu</em> lebih dari 24 jam otomatis dibatalkan oleh sistem.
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
