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
    {{-- Simplicity is the ultimate sophistication. - Leonardo da Vinci --}}


    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden" onclick="closeSidebar()"></div>

@include('asidebar')

    <div class="lg:pl-64">

        <header class="sticky top-0 z-30 border-b border-line bg-cream/90 backdrop-blur-lg">
            <div class="flex h-14 items-center gap-3 px-4 sm:px-6">
                <button onclick="openSidebar()" class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm lg:hidden" aria-label="Menu">☰</button>

                <div class="hidden items-center gap-2 text-[13px] text-muted sm:flex">
                    <span>Admin</span>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Dashboard</span>
                </div>

                <div class="ml-auto hidden md:block">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input
                            type="text"
                            placeholder="Cari toko, pengguna, produk…"
                            class="w-64 rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                        >
                    </div>
                </div>

                <div class="ml-auto flex items-center gap-2 md:ml-0">
                    <button class="relative grid size-9 place-items-center rounded-lg border border-line bg-white text-sm transition hover:border-brand-500" aria-label="Notifikasi">
                        🔔
                        <span class="absolute -right-1 -top-1 grid size-4 place-items-center rounded-full bg-danger text-[9px] font-bold text-white">3</span>
                    </button>
                    <button class="hidden rounded-lg bg-brand-500 px-3.5 py-2 text-[13px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:bg-brand-600 sm:inline-flex">
                        + Toko Baru
                    </button>
                    <div class="grid size-9 place-items-center rounded-lg bg-gradient-to-br from-ink-800 to-ink-900 text-[11px] font-bold text-white">AD</div>
                </div>
            </div>
        </header>

        <main class="p-4 sm:p-6">

            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Halo Admin 👋</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Berikut ringkasan aktivitas Pasarku hari ini.</p>
                </div>
                <div class="flex items-center gap-2">
                    <select class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] font-medium outline-none transition focus:border-brand-500">
                        <option>7 hari terakhir</option>
                        <option>30 hari terakhir</option>
                        <option>Bulan ini</option>
                        <option>Tahun ini</option>
                    </select>
                    <button class="rounded-lg border border-line bg-white px-3 py-2 text-[13px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                        📥 Export
                    </button>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Pendapatan</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">Rp 45,3jt</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-[#E8FFF8] text-base text-mint">💰</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 12,4%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Toko Aktif</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">1.248</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">🏪</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 8,1%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Produk</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">8.432</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-[#EEF2FF] text-base text-info">📦</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 5,7%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Pengguna</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">12.580</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-[#FFF3C4] text-base text-warn">👥</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-danger/10 px-1.5 py-0.5 font-bold text-danger">▼ 1,2%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>
            </div>

            <div class="mt-4 grid gap-4 lg:grid-cols-3">

                <div class="rounded-2xl border border-line bg-white p-5 lg:col-span-2">
                    <div class="mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-bold">Pendapatan 7 Hari Terakhir</h2>
                            <p class="mt-0.5 text-[12px] text-muted">Dari sewa aplikasi Rp15.000/bulan</p>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-extrabold text-brand-500">Rp 10,5jt</div>
                            <div class="text-[11px] text-mint">▲ 12,4%</div>
                        </div>
                    </div>

                    <div class="flex h-40 items-end gap-2 sm:gap-3">
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/80 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 45%"></div>
                            <span class="text-[10px] text-muted">Sen</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/80 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 62%"></div>
                            <span class="text-[10px] text-muted">Sel</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/80 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 38%"></div>
                            <span class="text-[10px] text-muted">Rab</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/80 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 78%"></div>
                            <span class="text-[10px] text-muted">Kam</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/80 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 65%"></div>
                            <span class="text-[10px] text-muted">Jum</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500 to-brand-400 ring-2 ring-brand-500/20 ring-offset-2 transition-all" style="height: 92%"></div>
                            <span class="text-[10px] font-bold text-brand-600">Sab</span>
                        </div>
                        <div class="group flex flex-1 flex-col items-center gap-1">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500/80 to-brand-400 transition-all group-hover:from-brand-500 group-hover:to-brand-400" style="height: 55%"></div>
                            <span class="text-[10px] text-muted">Min</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-5">
                    <h2 class="text-base font-bold">Status Toko</h2>
                    <p class="mt-0.5 text-[12px] text-muted">Ringkasan verifikasi toko</p>

                    <div class="mt-4 space-y-3">
                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <span class="size-2 rounded-full bg-warn"></span>
                                    Pending
                                </span>
                                <span class="font-bold">12</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-warn" style="width: 8%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <span class="size-2 rounded-full bg-mint"></span>
                                    Terverifikasi
                                </span>
                                <span class="font-bold">1.248</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-mint" style="width: 82%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <span class="size-2 rounded-full bg-danger"></span>
                                    Ditolak
                                </span>
                                <span class="font-bold">34</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-danger" style="width: 2.5%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <span class="size-2 rounded-full bg-muted"></span>
                                    Tidak Aktif
                                </span>
                                <span class="font-bold">215</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                <div class="h-full rounded-full bg-muted" style="width: 14%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center gap-2 rounded-lg bg-brand-50 p-3">
                        <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-brand-500 text-[11px] text-white">!</span>
                        <div class="min-w-0 flex-1">
                            <div class="text-[12px] font-semibold text-brand-600">12 toko menunggu verifikasi</div>
                            <a href="#" class="text-[11px] font-medium text-brand-500 underline-offset-2 hover:underline">Tinjau sekarang →</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 overflow-hidden rounded-2xl border border-line bg-white">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-4 sm:p-5">
                    <div>
                        <h2 class="text-base font-bold">Toko Menunggu Verifikasi</h2>
                        <p class="mt-0.5 text-[12px] text-muted">Tinjau data toko yang baru mendaftar</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-warn/10 px-2.5 py-1 text-[11px] font-bold text-warn">12 pending</span>
                        <a href="#" class="rounded-lg border border-line px-3 py-1.5 text-[12px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                            Lihat semua →
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-line bg-cream/50">
                            <tr class="text-[11.5px] font-bold uppercase tracking-wider text-muted">
                                <th class="px-4 py-3 sm:px-5">Toko</th>
                                <th class="px-4 py-3">Lokasi</th>
                                <th class="hidden px-4 py-3 sm:table-cell">Kontak</th>
                                <th class="hidden px-4 py-3 md:table-cell">Tanggal Daftar</th>
                                <th class="px-4 py-3 text-right sm:px-5">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr class="transition hover:bg-cream/30">
                                <td class="px-4 py-3 sm:px-5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-sm text-white">RG</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">Rizky Gadget Store</div>
                                            <div class="truncate text-[11.5px] text-muted">pasarku.id/toko/rizky-gadget-store</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-[12.5px]">📍 Jakarta Selatan</div>
                                    <div class="text-[11px] text-muted">DKI Jakarta</div>
                                </td>
                                <td class="hidden px-4 py-3 sm:table-cell">
                                    <div class="text-[12.5px]">📱 0812-3456-7890</div>
                                    <div class="text-[11px] text-muted">wa: 0812-3456-7890</div>
                                </td>
                                <td class="hidden px-4 py-3 text-[12px] text-muted md:table-cell">3 jam lalu</td>
                                <td class="px-4 py-3 text-right sm:px-5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button class="rounded-lg bg-mint/10 px-2.5 py-1.5 text-[11.5px] font-semibold text-mint transition hover:bg-mint hover:text-white">✓ Setujui</button>
                                        <button class="rounded-lg bg-danger/10 px-2.5 py-1.5 text-[11.5px] font-semibold text-danger transition hover:bg-danger hover:text-white">✕ Tolak</button>
                                        <button class="grid size-7 place-items-center rounded-lg border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                    </div>
                                </td>
                            </tr>

                            <tr class="transition hover:bg-cream/30">
                                <td class="px-4 py-3 sm:px-5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-sm text-white">SW</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">Siti Wulandari Fashion</div>
                                            <div class="truncate text-[11.5px] text-muted">pasarku.id/toko/siti-wulandari</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-[12.5px]">📍 Bandung</div>
                                    <div class="text-[11px] text-muted">Jawa Barat</div>
                                </td>
                                <td class="hidden px-4 py-3 sm:table-cell">
                                    <div class="text-[12.5px]">📱 0821-9876-5432</div>
                                    <div class="text-[11px] text-muted">wa: 0821-9876-5432</div>
                                </td>
                                <td class="hidden px-4 py-3 text-[12px] text-muted md:table-cell">6 jam lalu</td>
                                <td class="px-4 py-3 text-right sm:px-5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button class="rounded-lg bg-mint/10 px-2.5 py-1.5 text-[11.5px] font-semibold text-mint transition hover:bg-mint hover:text-white">✓ Setujui</button>
                                        <button class="rounded-lg bg-danger/10 px-2.5 py-1.5 text-[11.5px] font-semibold text-danger transition hover:bg-danger hover:text-white">✕ Tolak</button>
                                        <button class="grid size-7 place-items-center rounded-lg border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                    </div>
                                </td>
                            </tr>

                            <tr class="transition hover:bg-cream/30">
                                <td class="px-4 py-3 sm:px-5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#E0F7F0] to-[#B8E8D8] text-sm text-white">BP</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">Budi Furnitur Jaya</div>
                                            <div class="truncate text-[11.5px] text-muted">pasarku.id/toko/budi-furnitur</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-[12.5px]">📍 Surabaya</div>
                                    <div class="text-[11px] text-muted">Jawa Timur</div>
                                </td>
                                <td class="hidden px-4 py-3 sm:table-cell">
                                    <div class="text-[12.5px]">📱 0856-1122-3344</div>
                                    <div class="text-[11px] text-muted">wa: 0856-1122-3344</div>
                                </td>
                                <td class="hidden px-4 py-3 text-[12px] text-muted md:table-cell">1 hari lalu</td>
                                <td class="px-4 py-3 text-right sm:px-5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button class="rounded-lg bg-mint/10 px-2.5 py-1.5 text-[11.5px] font-semibold text-mint transition hover:bg-mint hover:text-white">✓ Setujui</button>
                                        <button class="rounded-lg bg-danger/10 px-2.5 py-1.5 text-[11.5px] font-semibold text-danger transition hover:bg-danger hover:text-white">✕ Tolak</button>
                                        <button class="grid size-7 place-items-center rounded-lg border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                    </div>
                                </td>
                            </tr>

                            <tr class="transition hover:bg-cream/30">
                                <td class="px-4 py-3 sm:px-5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#F0D9FF] to-[#D9B8FF] text-sm text-white">AP</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">Adi Perkakas</div>
                                            <div class="truncate text-[11.5px] text-muted">pasarku.id/toko/adi-perkakas</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-[12.5px]">📍 Semarang</div>
                                    <div class="text-[11px] text-muted">Jawa Tengah</div>
                                </td>
                                <td class="hidden px-4 py-3 sm:table-cell">
                                    <div class="text-[12.5px]">📱 0857-9876-1234</div>
                                    <div class="text-[11px] text-muted">wa: 0857-9876-1234</div>
                                </td>
                                <td class="hidden px-4 py-3 text-[12px] text-muted md:table-cell">1 hari lalu</td>
                                <td class="px-4 py-3 text-right sm:px-5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button class="rounded-lg bg-mint/10 px-2.5 py-1.5 text-[11.5px] font-semibold text-mint transition hover:bg-mint hover:text-white">✓ Setujui</button>
                                        <button class="rounded-lg bg-danger/10 px-2.5 py-1.5 text-[11.5px] font-semibold text-danger transition hover:bg-danger hover:text-white">✕ Tolak</button>
                                        <button class="grid size-7 place-items-center rounded-lg border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 grid gap-4 lg:grid-cols-3">

                <div class="rounded-2xl border border-line bg-white p-5 lg:col-span-2">
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold">Produk Terbaru</h2>
                            <p class="mt-0.5 text-[12px] text-muted">10 produk terakhir yang diupload</p>
                        </div>
                        <a href="#" class="text-[12px] font-semibold text-brand-500 hover:text-brand-600">Lihat semua →</a>
                    </div>

                    <div class="space-y-2.5">
                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5">
                            <div class="grid size-11 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-xl">📱</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[13px] font-semibold">iPhone 12 Pro 128GB</div>
                                <div class="truncate text-[11px] text-muted">Rizky Gadget Store · 3 jam lalu</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[13px] font-bold text-brand-500">Rp 6.500.000</div>
                                <span class="rounded-full bg-brand-50 px-1.5 py-0.5 text-[10px] font-bold text-brand-600">Bekas</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5">
                            <div class="grid size-11 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#D4E4FF] to-[#A5C7FF] text-xl">💻</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[13px] font-semibold">MacBook Air M1 2020</div>
                                <div class="truncate text-[11px] text-muted">Siti Wulandari · 5 jam lalu</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[13px] font-bold text-brand-500">Rp 9.800.000</div>
                                <span class="rounded-full bg-[#EEF2FF] px-1.5 py-0.5 text-[10px] font-bold text-info">Layak</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5">
                            <div class="grid size-11 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFE4D3] to-[#FFC9A8] text-xl">🪑</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[13px] font-semibold">Kursi Ergonomis Mesh</div>
                                <div class="truncate text-[11px] text-muted">Budi Furnitur Jaya · 1 hari lalu</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[13px] font-bold text-brand-500">Rp 750.000</div>
                                <span class="rounded-full bg-brand-50 px-1.5 py-0.5 text-[10px] font-bold text-brand-600">Bekas</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-xl border border-line p-2.5">
                            <div class="grid size-11 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#E0F7F0] to-[#B8E8D8] text-xl">👟</div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-[13px] font-semibold">Nike Air Max 270</div>
                                <div class="truncate text-[11px] text-muted">Andi Sport · 1 hari lalu</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[13px] font-bold text-brand-500">Rp 1.200.000</div>
                                <span class="rounded-full bg-mint/10 px-1.5 py-0.5 text-[10px] font-bold text-mint">Baru</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-5">
                    <div class="mb-4">
                        <h2 class="text-base font-bold">Aktivitas Terkini</h2>
                        <p class="mt-0.5 text-[12px] text-muted">Real-time log sistem</p>
                    </div>

                    <div class="space-y-3.5">
                        <div class="flex gap-2.5">
                            <span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-warn/10 text-[10px]">🏪</span>
                            <div class="min-w-0">
                                <div class="text-[12.5px] leading-snug"><strong>Toko baru</strong> menunggu verifikasi</div>
                                <div class="text-[11px] text-muted">Rizky Gadget Store · 3 jam lalu</div>
                            </div>
                        </div>
                        <div class="flex gap-2.5">
                            <span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-mint/10 text-[10px]">✓</span>
                            <div class="min-w-0">
                                <div class="text-[12.5px] leading-snug">Toko <strong>disetujui</strong> oleh admin</div>
                                <div class="text-[11px] text-muted">Siti Wulandari · 4 jam lalu</div>
                            </div>
                        </div>
                        <div class="flex gap-2.5">
                            <span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-info/10 text-[10px]">💳</span>
                            <div class="min-w-0">
                                <div class="text-[12.5px] leading-snug"><strong>Langganan baru</strong> Rp15.000</div>
                                <div class="text-[11px] text-muted">Budi Furnitur Jaya · 5 jam lalu</div>
                            </div>
                        </div>
                        <div class="flex gap-2.5">
                            <span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-danger/10 text-[10px]">✕</span>
                            <div class="min-w-0">
                                <div class="text-[12.5px] leading-snug">Toko <strong>ditolak</strong></div>
                                <div class="text-[11px] text-muted">Alasan: alamat tidak valid · 6 jam lalu</div>
                            </div>
                        </div>
                        <div class="flex gap-2.5">
                            <span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-brand-50 text-[10px]">👤</span>
                            <div class="min-w-0">
                                <div class="text-[12.5px] leading-snug"><strong>12 pengguna baru</strong> mendaftar</div>
                                <div class="text-[11px] text-muted">Hari ini · 8 jam lalu</div>
                            </div>
                        </div>
                    </div>

                    <a href="#" class="mt-4 flex items-center justify-center gap-1.5 rounded-lg border border-line py-2 text-[12px] font-semibold text-muted transition hover:border-brand-500 hover:text-brand-500">
                        Lihat semua log →
                    </a>
                </div>
            </div>

        </main>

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
