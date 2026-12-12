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
    {{-- Nothing worth having comes easy. - Theodore Roosevelt --}}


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
                    <span>Sistem</span>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Activity Log</span>
                </div>

                <div class="ml-auto flex items-center gap-2">
                    <button class="hidden rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500 sm:inline-flex">
                        📥 Export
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

            {{-- heading --}}
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Activity Log</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Rekam jejak semua aktivitas di sistem Pasarku.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-mint/10 px-3 py-1.5 text-[11.5px] font-semibold text-mint">
                        <span class="size-1.5 rounded-full bg-mint"></span> Live
                    </span>
                    <button class="rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                        🔄 Refresh
                    </button>
                </div>
            </div>

            {{-- ===================== SUMMARY CARDS ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[11.5px] font-medium text-muted">Aktivitas Hari Ini</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight">847</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">📜</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 12,3%</span>
                        <span class="text-muted">vs kemarin</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[11.5px] font-medium text-muted">User Aktif</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight text-info">342</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-[#EEF2FF] text-base text-info">👥</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11px]">
                        <span class="text-muted">unik hari ini</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[11.5px] font-medium text-muted">Aksi Admin</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight text-warn">128</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-warn/10 text-base text-warn">👑</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11px]">
                        <span class="text-muted">create / update / delete</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[11.5px] font-medium text-muted">Login Gagal</div>
                            <div class="mt-1 text-xl font-extrabold tracking-tight text-danger">7</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-danger/10 text-base text-danger">⚠️</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11px]">
                        <span class="rounded-full bg-danger/10 px-1.5 py-0.5 font-bold text-danger">perlu ditinjau</span>
                    </div>
                </div>
            </div>

            {{-- ===================== FILTER BAR ===================== --}}
            <div class="mb-4 rounded-2xl border border-line bg-white p-3 sm:p-4">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto_auto_auto]">

                    {{-- search --}}
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" id="logSearch" placeholder="Cari aktor, aksi, atau target…"
                            class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                    </div>

                    {{-- actor type --}}
                    <select id="logActor" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                        <option value="">Semua Aktor</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                        <option value="system">Sistem</option>
                    </select>

                    {{-- action --}}
                    <select id="logAction" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                        <option value="">Semua Aksi</option>
                        <option value="create">Create</option>
                        <option value="update">Update</option>
                        <option value="delete">Delete</option>
                        <option value="login">Login</option>
                        <option value="logout">Logout</option>
                        <option value="verify">Verify</option>
                        <option value="suspend">Suspend</option>
                        <option value="payment">Payment</option>
                    </select>

                    {{-- date range --}}
                    <div class="flex items-center gap-1 rounded-lg bg-cream p-1">
                        <button data-range="today" class="rangeTab rounded-md bg-white px-3 py-1.5 text-[12px] font-semibold text-brand-600 shadow-sm transition">Hari Ini</button>
                        <button data-range="7d" class="rangeTab rounded-md px-3 py-1.5 text-[12px] font-semibold text-muted transition hover:text-ink-900">7 Hari</button>
                        <button data-range="30d" class="rangeTab rounded-md px-3 py-1.5 text-[12px] font-semibold text-muted transition hover:text-ink-900">30 Hari</button>
                    </div>

                    <div class="flex gap-2">
                        <button type="button" class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-brand-600 sm:flex-none">
                            Filter
                        </button>
                        <button type="button" class="grid place-items-center rounded-lg border border-line px-3 py-2 text-[13px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">
                            ↺
                        </button>
                    </div>
                </div>
            </div>

            {{-- ===================== COUNT + VIEW MODE ===================== --}}
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <div class="text-[12.5px] text-muted">
                    Menampilkan <strong class="font-bold text-ink-900">1–20</strong> dari <strong class="font-bold text-ink-900">847</strong> aktivitas
                </div>

                <div class="flex items-center gap-1 rounded-lg bg-white p-1 ring-1 ring-line">
                    <button data-view="grouped" class="viewTab flex items-center gap-1.5 rounded-md bg-brand-500 px-3 py-1.5 text-[11.5px] font-semibold text-white transition">
                        📅 Grouped
                    </button>
                    <button data-view="flat" class="viewTab flex items-center gap-1.5 rounded-md px-3 py-1.5 text-[11.5px] font-semibold text-muted transition hover:text-ink-900">
                        📋 Flat
                    </button>
                </div>
            </div>

            {{-- ===================== LOG TABLE (GROUPED BY DAY) ===================== --}}
            <div id="logContainer" class="space-y-4">

                {{-- ============ GROUP: HARI INI ============ --}}
                <div class="logGroup" data-group="today">
                    <div class="mb-2 flex items-center gap-3">
                        <h3 class="text-[13px] font-extrabold text-ink-900">Hari Ini</h3>
                        <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[10.5px] font-bold text-brand-600">12 aktivitas</span>
                        <span class="h-px flex-1 bg-line"></span>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-line bg-white">
                        <div class="divide-y divide-line">

                            {{-- LOG 1: admin update status toko --}}
                            <div class="logRow group" data-actor="admin" data-action="verify">
                                <button class="logToggle flex w-full items-start gap-3 p-4 text-left transition hover:bg-cream/30" aria-expanded="false">
                                    <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-mint/10 text-base text-mint">✓</div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-[13px] font-semibold">Admin Pasarku</span>
                                            <span class="text-[12px] text-muted">memverifikasi toko</span>
                                            <span class="font-semibold text-[13px] text-brand-500">Rizky Gadget Store</span>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                            <span class="inline-flex items-center gap-1">⏰ 2 menit lalu</span>
                                            <span class="inline-flex items-center gap-1">🌐 103.28.14.22</span>
                                            <span class="inline-flex items-center gap-1">💻 Chrome · macOS</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="hidden rounded-full bg-mint/10 px-2 py-0.5 text-[10px] font-bold text-mint sm:inline-flex">VERIFY</span>
                                        <span class="chevron text-lg text-muted transition group-[.open]:rotate-180">⌄</span>
                                    </div>
                                </button>

                                <div class="logDetail hidden border-t border-line bg-cream/30 px-4 py-4">
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Target</div>
                                            <div class="text-[12.5px] font-semibold">Store #128 · Rizky Gadget Store</div>
                                            <div class="mt-1 text-[11px] text-muted">pasarku.id/toko/rizky-gadget-store</div>
                                        </div>
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Perubahan</div>
                                            <div class="flex items-center gap-2 text-[12px]">
                                                <span class="rounded bg-warn/10 px-1.5 py-0.5 font-mono text-[10.5px] text-warn">pending</span>
                                                <span class="text-muted">→</span>
                                                <span class="rounded bg-mint/10 px-1.5 py-0.5 font-mono text-[10.5px] text-mint">verified</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3 rounded-lg bg-ink-900 p-3 font-mono text-[11px] leading-relaxed text-[#A0A0B8]">
                                        <div><span class="text-mint">POST</span> /admin/stores/128/verify</div>
                                        <div class="mt-1">{ "status": "verified", "verified_at": "2026-11-21 14:32:18" }</div>
                                    </div>
                                </div>
                            </div>

                            {{-- LOG 2: user login --}}
                            <div class="logRow group" data-actor="user" data-action="login">
                                <button class="logToggle flex w-full items-start gap-3 p-4 text-left transition hover:bg-cream/30" aria-expanded="false">
                                    <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">🔑</div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-[13px] font-semibold">Dina Maulida</span>
                                            <span class="text-[12px] text-muted">login berhasil</span>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                            <span class="inline-flex items-center gap-1">⏰ 5 menit lalu</span>
                                            <span class="inline-flex items-center gap-1">🌐 114.122.35.7</span>
                                            <span class="inline-flex items-center gap-1">📱 Mobile · Android</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="hidden rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-600 sm:inline-flex">LOGIN</span>
                                        <span class="chevron text-lg text-muted transition group-[.open]:rotate-180">⌄</span>
                                    </div>
                                </button>

                                <div class="logDetail hidden border-t border-line bg-cream/30 px-4 py-4">
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">User</div>
                                            <div class="text-[12.5px] font-semibold">Dina Maulida · #3421</div>
                                            <div class="mt-1 text-[11px] text-muted">dina.m@email.com</div>
                                        </div>
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Lokasi</div>
                                            <div class="text-[12.5px] font-semibold">Jakarta Selatan, ID</div>
                                            <div class="mt-1 text-[11px] text-muted">Mobile · Android 14 · Chrome</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- LOG 3: product delete by admin --}}
                            <div class="logRow group" data-actor="admin" data-action="delete">
                                <button class="logToggle flex w-full items-start gap-3 p-4 text-left transition hover:bg-cream/30" aria-expanded="false">
                                    <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-danger/10 text-base text-danger">🗑️</div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-[13px] font-semibold">Admin Pasarku</span>
                                            <span class="text-[12px] text-muted">menghapus produk</span>
                                            <span class="font-semibold text-[13px] text-brand-500">iPhone 8 64GB</span>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                            <span class="inline-flex items-center gap-1">⏰ 12 menit lalu</span>
                                            <span class="inline-flex items-center gap-1">🌐 103.28.14.22</span>
                                            <span class="inline-flex items-center gap-1">💻 Chrome · macOS</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="hidden rounded-full bg-danger/10 px-2 py-0.5 text-[10px] font-bold text-danger sm:inline-flex">DELETE</span>
                                        <span class="chevron text-lg text-muted transition group-[.open]:rotate-180">⌄</span>
                                    </div>
                                </button>

                                <div class="logDetail hidden border-t border-line bg-cream/30 px-4 py-4">
                                    <div class="rounded-lg border border-danger/30 bg-danger/5 p-3">
                                        <div class="mb-1 flex items-center gap-1.5 text-[11px] font-bold text-danger">⚠️ Alasan</div>
                                        <div class="text-[12px] text-ink-800/90">Produk melanggar aturan: mengandung kata-kata terlarang di deskripsi.</div>
                                    </div>
                                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Produk</div>
                                            <div class="text-[12.5px] font-semibold">Product #8421 · iPhone 8 64GB</div>
                                            <div class="mt-1 text-[11px] text-muted">Milik: Rizky Gadget Store</div>
                                        </div>
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Harga</div>
                                            <div class="text-[12.5px] font-semibold">Rp 2.100.000</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- LOG 4: payment verified --}}
                            <div class="logRow group" data-actor="admin" data-action="payment">
                                <button class="logToggle flex w-full items-start gap-3 p-4 text-left transition hover:bg-cream/30" aria-expanded="false">
                                    <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">💵</div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-[13px] font-semibold">Admin Pasarku</span>
                                            <span class="text-[12px] text-muted">memverifikasi pembayaran</span>
                                            <span class="font-semibold text-[13px] text-brand-500">#PAY-2026-0842</span>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                            <span class="inline-flex items-center gap-1">⏰ 18 menit lalu</span>
                                            <span class="inline-flex items-center gap-1">🌐 103.28.14.22</span>
                                            <span class="inline-flex items-center gap-1">💻 Chrome · macOS</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="hidden rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-600 sm:inline-flex">PAYMENT</span>
                                        <span class="chevron text-lg text-muted transition group-[.open]:rotate-180">⌄</span>
                                    </div>
                                </button>

                                <div class="logDetail hidden border-t border-line bg-cream/30 px-4 py-4">
                                    <div class="grid gap-3 sm:grid-cols-3">
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Nominal</div>
                                            <div class="text-[13px] font-extrabold text-brand-500">Rp 40.000</div>
                                        </div>
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Paket</div>
                                            <div class="text-[12.5px] font-semibold">Paket 3 Bulan</div>
                                        </div>
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Toko</div>
                                            <div class="text-[12.5px] font-semibold">Siti Wulandari Fashion</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- LOG 5: login failed --}}
                            <div class="logRow group" data-actor="user" data-action="login">
                                <button class="logToggle flex w-full items-start gap-3 p-4 text-left transition hover:bg-cream/30" aria-expanded="false">
                                    <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-danger/10 text-base text-danger">⚠️</div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-[13px] font-semibold">Unknown</span>
                                            <span class="text-[12px] text-muted">gagal login (3x percobaan)</span>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                            <span class="inline-flex items-center gap-1">⏰ 25 menit lalu</span>
                                            <span class="inline-flex items-center gap-1">🌐 45.126.118.9</span>
                                            <span class="inline-flex items-center gap-1">💻 Windows · Firefox</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="hidden rounded-full bg-danger/10 px-2 py-0.5 text-[10px] font-bold text-danger sm:inline-flex">FAILED</span>
                                        <span class="chevron text-lg text-muted transition group-[.open]:rotate-180">⌄</span>
                                    </div>
                                </button>

                                <div class="logDetail hidden border-t border-line bg-cream/30 px-4 py-4">
                                    <div class="rounded-lg border border-danger/30 bg-danger/5 p-3">
                                        <div class="mb-1 flex items-center gap-1.5 text-[11px] font-bold text-danger">⚠️ Peringatan</div>
                                        <div class="text-[12px] text-ink-800/90">3 kali gagal login dari IP 45.126.118.9 dalam 10 menit. Akun sudah dilock sementara selama 15 menit.</div>
                                    </div>
                                    <div class="mt-3 rounded-lg bg-ink-900 p-3 font-mono text-[11px] leading-relaxed text-[#A0A0B8]">
                                        <div><span class="text-danger">POST</span> /login · email: budi.p@email.com</div>
                                        <div class="mt-1">{ "error": "invalid_credentials", "attempts": 3 }</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ============ GROUP: KEMARIN ============ --}}
                <div class="logGroup" data-group="yesterday">
                    <div class="mb-2 flex items-center gap-3">
                        <h3 class="text-[13px] font-extrabold text-ink-900">Kemarin</h3>
                        <span class="rounded-full bg-cream px-2 py-0.5 text-[10.5px] font-bold text-muted">324 aktivitas</span>
                        <span class="h-px flex-1 bg-line"></span>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-line bg-white">
                        <div class="divide-y divide-line">

                            {{-- LOG 6: system auto-suspend --}}
                            <div class="logRow group" data-actor="system" data-action="suspend">
                                <button class="logToggle flex w-full items-start gap-3 p-4 text-left transition hover:bg-cream/30" aria-expanded="false">
                                    <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-warn/10 text-base text-warn">⏸️</div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-[13px] font-semibold">Sistem</span>
                                            <span class="text-[12px] text-muted">auto-suspend toko</span>
                                            <span class="font-semibold text-[13px] text-brand-500">Rina Koleksi</span>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                            <span class="inline-flex items-center gap-1">⏰ 1 hari lalu</span>
                                            <span class="inline-flex items-center gap-1">🤖 cron:auto_suspend</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="hidden rounded-full bg-warn/10 px-2 py-0.5 text-[10px] font-bold text-warn sm:inline-flex">SUSPEND</span>
                                        <span class="chevron text-lg text-muted transition group-[.open]:rotate-180">⌄</span>
                                    </div>
                                </button>

                                <div class="logDetail hidden border-t border-line bg-cream/30 px-4 py-4">
                                    <div class="rounded-lg border border-warn/30 bg-warn/5 p-3">
                                        <div class="mb-1 text-[11px] font-bold text-warn">📌 Alasan</div>
                                        <div class="text-[12px] text-ink-800/90">Langganan sudah expired lebih dari 7 hari tanpa perpanjangan.</div>
                                    </div>
                                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Expired</div>
                                            <div class="text-[12.5px] font-semibold">14 Nov 2026</div>
                                        </div>
                                        <div class="rounded-lg border border-line bg-white p-3">
                                            <div class="mb-1 text-[10.5px] font-bold uppercase tracking-wide text-muted">Grace Period</div>
                                            <div class="text-[12.5px] font-semibold">7 hari</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- LOG 7: update profile --}}
                            <div class="logRow group" data-actor="user" data-action="update">
                                <button class="logToggle flex w-full items-start gap-3 p-4 text-left transition hover:bg-cream/30" aria-expanded="false">
                                    <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-info/10 text-base text-info">✏️</div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-[13px] font-semibold">Rizky Ananda</span>
                                            <span class="text-[12px] text-muted">memperbarui</span>
                                            <span class="font-semibold text-[13px] text-brand-500">profil toko</span>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                            <span class="inline-flex items-center gap-1">⏰ 1 hari lalu</span>
                                            <span class="inline-flex items-center gap-1">🌐 114.122.10.5</span>
                                            <span class="inline-flex items-center gap-1">📱 Mobile · iOS</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="hidden rounded-full bg-info/10 px-2 py-0.5 text-[10px] font-bold text-info sm:inline-flex">UPDATE</span>
                                        <span class="chevron text-lg text-muted transition group-[.open]:rotate-180">⌄</span>
                                    </div>
                                </button>

                                <div class="logDetail hidden border-t border-line bg-cream/30 px-4 py-4">
                                    <div class="mb-3 text-[11px] font-bold uppercase tracking-wide text-muted">Perubahan</div>
                                    <div class="overflow-hidden rounded-lg border border-line bg-white">
                                        <table class="w-full text-[12px]">
                                            <thead class="bg-cream/50">
                                                <tr class="text-left text-[10.5px] font-bold uppercase text-muted">
                                                    <th class="px-3 py-2">Field</th>
                                                    <th class="px-3 py-2">Sebelum</th>
                                                    <th class="px-3 py-2">Sesudah</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-line">
                                                <tr>
                                                    <td class="px-3 py-2 font-medium">Phone</td>
                                                    <td class="px-3 py-2 font-mono text-[11px] text-muted">021-12345678</td>
                                                    <td class="px-3 py-2 font-mono text-[11px] text-mint">0812-3456-7890</td>
                                                </tr>
                                                <tr>
                                                    <td class="px-3 py-2 font-medium">Description</td>
                                                    <td class="px-3 py-2 text-[11px] text-muted truncate max-w-[150px]">Toko gadget terpercaya...</td>
                                                    <td class="px-3 py-2 text-[11px] text-mint truncate max-w-[150px]">Toko gadget & aksesoris original...</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- LOG 8: create category --}}
                            <div class="logRow group" data-actor="admin" data-action="create">
                                <button class="logToggle flex w-full items-start gap-3 p-4 text-left transition hover:bg-cream/30" aria-expanded="false">
                                    <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-mint/10 text-base text-mint">➕</div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-[13px] font-semibold">Admin Pasarku</span>
                                            <span class="text-[12px] text-muted">menambahkan kategori baru</span>
                                            <span class="font-semibold text-[13px] text-brand-500">Smartwatch</span>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                            <span class="inline-flex items-center gap-1">⏰ 1 hari lalu</span>
                                            <span class="inline-flex items-center gap-1">🌐 103.28.14.22</span>
                                            <span class="inline-flex items-center gap-1">💻 Chrome · macOS</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="hidden rounded-full bg-mint/10 px-2 py-0.5 text-[10px] font-bold text-mint sm:inline-flex">CREATE</span>
                                        <span class="chevron text-lg text-muted transition group-[.open]:rotate-180">⌄</span>
                                    </div>
                                </button>

                                <div class="logDetail hidden border-t border-line bg-cream/30 px-4 py-4">
                                    <div class="rounded-lg bg-ink-900 p-3 font-mono text-[11px] leading-relaxed text-[#A0A0B8]">
                                        <div><span class="text-mint">POST</span> /admin/categories</div>
                                        <div class="mt-1">{ "name": "Smartwatch", "slug": "smartwatch", "parent_id": 1, "status": "active" }</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            {{-- ===================== PAGINATION ===================== --}}
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line bg-white px-4 py-3">
                <div class="text-[12px] text-muted">
                    Halaman <strong class="text-ink-900">1</strong> dari <strong class="text-ink-900">43</strong>
                </div>
                <nav class="flex items-center gap-1" aria-label="Pagination">
                    <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500" disabled>‹</button>
                    <button class="grid size-8 place-items-center rounded-lg bg-brand-500 text-[12px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">1</button>
                    <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">2</button>
                    <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">3</button>
                    <span class="px-1 text-[12px] text-muted">…</span>
                    <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">43</button>
                    <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">›</button>
                </nav>
            </div>

            {{-- info --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Info:</strong> Log disimpan selama <strong>90 hari</strong>. Klik baris untuk melihat detail lengkap (JSON request, before/after value, IP & user-agent). Gunakan filter untuk audit trail tertentu.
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
