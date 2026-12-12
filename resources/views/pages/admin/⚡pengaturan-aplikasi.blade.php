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
    {{-- An unexamined life is not worth living. - Socrates --}}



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
                    <span class="font-semibold text-ink-900">Pengaturan</span>
                </div>

                <div class="ml-auto flex items-center gap-2">
                    <span id="saveStatus" class="hidden rounded-full bg-mint/10 px-3 py-1.5 text-[11.5px] font-semibold text-mint">
                        ✓ Tersimpan
                    </span>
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
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Pengaturan Aplikasi</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Kelola konfigurasi platform Pasarku.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="hidden rounded-lg border border-line bg-white px-3.5 py-2 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500 sm:inline-flex">
                        ↺ Reset
                    </button>
                    <button class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-4 py-2 text-[12.5px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
                        💾 Simpan Perubahan
                    </button>
                </div>
            </div>

            {{-- ===================== GRID LAYOUT ===================== --}}
            <div class="grid gap-4 lg:grid-cols-[240px_1fr]">

                {{-- ============ SETTINGS MENU (SIDEBAR KIRI) ============ --}}
                <aside class="lg:sticky lg:top-20 lg:self-start">
                    <nav id="settingsMenu" class="overflow-x-auto rounded-2xl border border-line bg-white p-1.5">
                        <div class="flex gap-1 lg:flex-col lg:gap-0.5">
                            <button data-section="general" class="settingsNav flex min-w-max items-center gap-2.5 rounded-lg bg-brand-50 px-3 py-2.5 text-left text-[13px] font-semibold text-brand-600 transition lg:w-full">
                                <span class="text-base">🏢</span> Umum
                            </button>
                            <button data-section="branding" class="settingsNav flex min-w-max items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-[13px] font-medium text-ink-800 transition hover:bg-cream lg:w-full">
                                <span class="text-base">🎨</span> Branding
                            </button>
                            <button data-section="pricing" class="settingsNav flex min-w-max items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-[13px] font-medium text-ink-800 transition hover:bg-cream lg:w-full">
                                <span class="text-base">💰</span> Harga & Langganan
                            </button>
                            <button data-section="payment" class="settingsNav flex min-w-max items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-[13px] font-medium text-ink-800 transition hover:bg-cream lg:w-full">
                                <span class="text-base">💳</span> Pembayaran
                            </button>
                            <button data-section="email" class="settingsNav flex min-w-max items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-[13px] font-medium text-ink-800 transition hover:bg-cream lg:w-full">
                                <span class="text-base">📧</span> Email & Notifikasi
                            </button>
                            <button data-section="security" class="settingsNav flex min-w-max items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-[13px] font-medium text-ink-800 transition hover:bg-cream lg:w-full">
                                <span class="text-base">🔒</span> Keamanan
                            </button>
                            <button data-section="api" class="settingsNav flex min-w-max items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-[13px] font-medium text-ink-800 transition hover:bg-cream lg:w-full">
                                <span class="text-base">🔌</span> API & Integrasi
                            </button>
                            <button data-section="maintenance" class="settingsNav flex min-w-max items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-[13px] font-medium text-ink-800 transition hover:bg-cream lg:w-full">
                                <span class="text-base">🛠️</span> Maintenance
                            </button>
                        </div>
                    </nav>
                </aside>

                {{-- ============ SETTINGS CONTENT ============ --}}
                <div id="settingsContent" class="min-w-0 space-y-4">

                    {{-- ===================== SECTION 1: UMUM ===================== --}}
                    <section data-panel="general" class="settingsPanel">
                        <div class="rounded-2xl border border-line bg-white">
                            <div class="border-b border-line p-5">
                                <h2 class="text-base font-bold">Informasi Umum</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Informasi dasar tentang platform marketplace.</p>
                            </div>
                            <div class="space-y-4 p-5">

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Nama Platform <span class="text-danger">*</span></label>
                                        <input type="text" value="Pasarku"
                                            class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Tagline</label>
                                        <input type="text" value="Jual Beli Barang Baru & Bekas"
                                            class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-[12.5px] font-semibold">Deskripsi Singkat</label>
                                    <textarea rows="3" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">Marketplace jual beli barang baru, bekas, lama, dan yang masih bisa dipakai. Cuma Rp15.000/bulan.</textarea>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Email Kontak</label>
                                        <input type="email" value="halo@pasarku.id"
                                            class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">No. WhatsApp Support</label>
                                        <input type="tel" value="0812-3456-7890"
                                            class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Zona Waktu</label>
                                        <select class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                            <option>Asia/Jakarta (WIB · UTC+7)</option>
                                            <option>Asia/Makassar (WITA · UTC+8)</option>
                                            <option>Asia/Jayapura (WIT · UTC+9)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Bahasa Default</label>
                                        <select class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                            <option>Bahasa Indonesia</option>
                                            <option>English</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Mata Uang</label>
                                        <select class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                            <option>IDR (Rp) — Rupiah</option>
                                            <option>USD ($) — Dollar</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Format Tanggal</label>
                                        <select class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                            <option>DD MMM YYYY (21 Nov 2026)</option>
                                            <option>YYYY-MM-DD (2026-11-21)</option>
                                            <option>DD/MM/YYYY (21/11/2026)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ===================== SECTION 2: BRANDING ===================== --}}
                    <section data-panel="branding" class="settingsPanel hidden">
                        <div class="rounded-2xl border border-line bg-white">
                            <div class="border-b border-line p-5">
                                <h2 class="text-base font-bold">Branding & Identitas Visual</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Logo, favicon, dan warna brand aplikasi.</p>
                            </div>
                            <div class="space-y-5 p-5">

                                {{-- logo --}}
                                <div>
                                    <label class="mb-2 block text-[12.5px] font-semibold">Logo Utama</label>
                                    <div class="flex items-center gap-4">
                                        <div class="grid size-20 shrink-0 place-items-center rounded-xl border-2 border-dashed border-line bg-cream text-3xl">
                                            🛒
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-line bg-white px-3.5 py-2 text-[12px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                                                <span>📁</span> Pilih Logo
                                                <input type="file" class="hidden" accept="image/*">
                                            </label>
                                            <p class="mt-1.5 text-[11px] text-muted">PNG/SVG transparan, max 2MB. Rekomendasi 512×512px.</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- favicon --}}
                                <div class="border-t border-line pt-4">
                                    <label class="mb-2 block text-[12.5px] font-semibold">Favicon</label>
                                    <div class="flex items-center gap-4">
                                        <div class="grid size-12 shrink-0 place-items-center rounded-lg border-2 border-dashed border-line bg-cream text-xl">
                                            🛒
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-line bg-white px-3.5 py-2 text-[12px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                                                <span>📁</span> Pilih Favicon
                                                <input type="file" class="hidden" accept="image/*">
                                            </label>
                                            <p class="mt-1.5 text-[11px] text-muted">ICO/PNG 32×32px. Muncul di tab browser.</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- brand color --}}
                                <div class="border-t border-line pt-4">
                                    <label class="mb-2 block text-[12.5px] font-semibold">Warna Brand</label>
                                    <div class="grid gap-3 sm:grid-cols-3">
                                        <div>
                                            <label class="mb-1 block text-[11px] font-medium text-muted">Primary</label>
                                            <div class="flex items-center gap-2">
                                                <div class="size-9 rounded-lg border border-line bg-brand-500"></div>
                                                <input type="text" value="#FF6B35" class="w-full rounded-lg border border-line bg-white px-3 py-2 font-mono text-[11.5px] outline-none transition focus:border-brand-500">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[11px] font-medium text-muted">Success</label>
                                            <div class="flex items-center gap-2">
                                                <div class="size-9 rounded-lg border border-line bg-mint"></div>
                                                <input type="text" value="#16C79A" class="w-full rounded-lg border border-line bg-white px-3 py-2 font-mono text-[11.5px] outline-none transition focus:border-brand-500">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[11px] font-medium text-muted">Danger</label>
                                            <div class="flex items-center gap-2">
                                                <div class="size-9 rounded-lg border border-line bg-danger"></div>
                                                <input type="text" value="#EF4444" class="w-full rounded-lg border border-line bg-white px-3 py-2 font-mono text-[11.5px] outline-none transition focus:border-brand-500">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ===================== SECTION 3: HARGA & LANGGANAN ===================== --}}
                    <section data-panel="pricing" class="settingsPanel hidden">
                        <div class="rounded-2xl border border-line bg-white">
                            <div class="border-b border-line p-5">
                                <h2 class="text-base font-bold">Harga & Langganan</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Pengaturan biaya sewa aplikasi untuk penjual.</p>
                            </div>
                            <div class="space-y-5 p-5">

                                {{-- info --}}
                                <div class="rounded-xl border border-brand-100 bg-brand-50/60 p-3.5 text-[12.5px] text-brand-600">
                                    💡 Paket utama sewa aplikasi: <strong>Rp15.000 / bulan</strong>. Biaya ini dapat diubah sesuai kebutuhan bisnis.
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Harga Bulanan (Rp)</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[12px] font-semibold text-muted">Rp</span>
                                            <input type="number" value="15000"
                                                class="w-full rounded-lg border border-line bg-white py-2.5 pl-10 pr-3 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Masa Aktif (Hari)</label>
                                        <input type="number" value="30"
                                            class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Grace Period (Hari)</label>
                                        <input type="number" value="7"
                                            class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                        <p class="mt-1 text-[11px] text-muted">Waktu tenggang sebelum toko disuspend otomatis.</p>
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Komisi Platform (%)</label>
                                        <input type="number" value="0" step="0.1"
                                            class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                        <p class="mt-1 text-[11px] text-muted">Biarkan 0 jika tanpa komisi per transaksi.</p>
                                    </div>
                                </div>

                                {{-- toggles --}}
                                <div class="space-y-3 border-t border-line pt-4">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <span class="switch mt-0.5">
                                            <input type="checkbox" checked>
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold">Auto-renew langganan</div>
                                            <p class="text-[11.5px] text-muted">Perpanjang otomatis jika tersedia saldo.</p>
                                        </div>
                                    </label>

                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <span class="switch mt-0.5">
                                            <input type="checkbox" checked>
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold">Auto-suspend toko expired</div>
                                            <p class="text-[11.5px] text-muted">Suspend toko jika melewati masa tenggang.</p>
                                        </div>
                                    </label>

                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <span class="switch mt-0.5">
                                            <input type="checkbox">
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold">Free trial untuk penjual baru</div>
                                            <p class="text-[11.5px] text-muted">Beri akses gratis 7 hari untuk penjual yang baru mendaftar.</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ===================== SECTION 4: PEMBAYARAN ===================== --}}
                    <section data-panel="payment" class="settingsPanel hidden">
                        <div class="rounded-2xl border border-line bg-white">
                            <div class="border-b border-line p-5">
                                <h2 class="text-base font-bold">Metode Pembayaran</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Aktifkan metode pembayaran yang tersedia untuk penjual.</p>
                            </div>
                            <div class="space-y-3 p-5">

                                {{-- transfer --}}
                                <div class="rounded-xl border border-line p-3.5">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <span class="switch">
                                            <input type="checkbox" checked>
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">🏦</div>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold">Transfer Bank</div>
                                            <p class="text-[11.5px] text-muted">BCA · BNI · BRI · Mandiri</p>
                                        </div>
                                    </label>
                                </div>

                                {{-- ewallet --}}
                                <div class="rounded-xl border border-line p-3.5">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <span class="switch">
                                            <input type="checkbox" checked>
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">📱</div>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold">E-Wallet</div>
                                            <p class="text-[11.5px] text-muted">GoPay · OVO · DANA · ShopeePay</p>
                                        </div>
                                    </label>
                                </div>

                                {{-- qris --}}
                                <div class="rounded-xl border border-line p-3.5">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <span class="switch">
                                            <input type="checkbox" checked>
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">📷</div>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold">QRIS</div>
                                            <p class="text-[11.5px] text-muted">Semua e-wallet & mobile banking yang support QRIS</p>
                                        </div>
                                    </label>
                                </div>

                                {{-- cod --}}
                                <div class="rounded-xl border border-line p-3.5">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <span class="switch">
                                            <input type="checkbox">
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">💵</div>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold">COD (Cash on Delivery)</div>
                                            <p class="text-[11.5px] text-muted">Bayar langsung saat barang diterima</p>
                                        </div>
                                    </label>
                                </div>

                                {{-- bank account --}}
                                <div class="mt-2 border-t border-line pt-4">
                                    <h3 class="mb-3 text-[13px] font-bold">Rekening Penampung Platform</h3>
                                    <div class="grid gap-3 sm:grid-cols-3">
                                        <input type="text" placeholder="Nama Bank" value="BCA" class="rounded-lg border border-line bg-white px-3 py-2.5 text-[12.5px] outline-none transition focus:border-brand-500">
                                        <input type="text" placeholder="No. Rekening" value="1234567890" class="rounded-lg border border-line bg-white px-3 py-2.5 text-[12.5px] outline-none transition focus:border-brand-500 sm:col-span-1">
                                        <input type="text" placeholder="Atas Nama" value="PT Pasarku Digital" class="rounded-lg border border-line bg-white px-3 py-2.5 text-[12.5px] outline-none transition focus:border-brand-500">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ===================== SECTION 5: EMAIL ===================== --}}
                    <section data-panel="email" class="settingsPanel hidden">
                        <div class="rounded-2xl border border-line bg-white">
                            <div class="border-b border-line p-5">
                                <h2 class="text-base font-bold">Email & Notifikasi</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Konfigurasi SMTP dan preferensi notifikasi.</p>
                            </div>
                            <div class="space-y-4 p-5">

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">SMTP Host</label>
                                        <input type="text" value="smtp.mailgun.org" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">SMTP Port</label>
                                        <input type="text" value="587" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Username</label>
                                        <input type="text" value="noreply@pasarku.id" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Password</label>
                                        <input type="password" value="••••••••••••" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">From Email</label>
                                        <input type="email" value="noreply@pasarku.id" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">From Name</label>
                                        <input type="text" value="Pasarku" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                    </div>
                                </div>

                                <div class="rounded-xl border border-line bg-cream/50 p-3">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="text-[12.5px]">
                                            <strong>Test email?</strong>
                                            <p class="text-[11px] text-muted">Kirim email percobaan untuk verifikasi konfigurasi.</p>
                                        </div>
                                        <button class="shrink-0 rounded-lg bg-ink-900 px-3.5 py-2 text-[11.5px] font-semibold text-white transition hover:bg-ink-800">
                                            📤 Kirim Test
                                        </button>
                                    </div>
                                </div>

                                {{-- notif prefs --}}
                                <div class="border-t border-line pt-4">
                                    <h3 class="mb-3 text-[13px] font-bold">Notifikasi Email</h3>
                                    <div class="space-y-3">
                                        <label class="flex items-start gap-3 cursor-pointer">
                                            <span class="switch mt-0.5">
                                                <input type="checkbox" checked>
                                                <span class="switch-track"></span>
                                                <span class="switch-thumb"></span>
                                            </span>
                                            <div class="flex-1">
                                                <div class="text-[13px] font-semibold">Notif pendaftaran toko baru</div>
                                                <p class="text-[11.5px] text-muted">Email ke admin saat ada toko baru mendaftar.</p>
                                            </div>
                                        </label>

                                        <label class="flex items-start gap-3 cursor-pointer">
                                            <span class="switch mt-0.5">
                                                <input type="checkbox" checked>
                                                <span class="switch-track"></span>
                                                <span class="switch-thumb"></span>
                                            </span>
                                            <div class="flex-1">
                                                <div class="text-[13px] font-semibold">Notif pembayaran masuk</div>
                                                <p class="text-[11.5px] text-muted">Email saat penjual upload bukti pembayaran.</p>
                                            </div>
                                        </label>

                                        <label class="flex items-start gap-3 cursor-pointer">
                                            <span class="switch mt-0.5">
                                                <input type="checkbox">
                                                <span class="switch-track"></span>
                                                <span class="switch-thumb"></span>
                                            </span>
                                            <div class="flex-1">
                                                <div class="text-[13px] font-semibold">Notif pesanan baru</div>
                                                <p class="text-[11.5px] text-muted">Email saat pesanan baru masuk ke platform.</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ===================== SECTION 6: KEAMANAN ===================== --}}
                    <section data-panel="security" class="settingsPanel hidden">
                        <div class="rounded-2xl border border-line bg-white">
                            <div class="border-b border-line p-5">
                                <h2 class="text-base font-bold">Keamanan</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Pengaturan keamanan akun dan akses.</p>
                            </div>
                            <div class="space-y-3 p-5">

                                <label class="flex items-start gap-3 cursor-pointer rounded-xl border border-line p-3.5">
                                    <span class="switch mt-0.5">
                                        <input type="checkbox" checked>
                                        <span class="switch-track"></span>
                                        <span class="switch-thumb"></span>
                                    </span>
                                    <div class="flex-1">
                                        <div class="text-[13px] font-semibold">Verifikasi Email Wajib</div>
                                        <p class="text-[11.5px] text-muted">Pengguna harus verifikasi email sebelum bisa bertransaksi.</p>
                                    </div>
                                </label>

                                <label class="flex items-start gap-3 cursor-pointer rounded-xl border border-line p-3.5">
                                    <span class="switch mt-0.5">
                                        <input type="checkbox" checked>
                                        <span class="switch-track"></span>
                                        <span class="switch-thumb"></span>
                                    </span>
                                    <div class="flex-1">
                                        <div class="text-[13px] font-semibold">Verifikasi 2FA untuk Admin</div>
                                        <p class="text-[11.5px] text-muted">Wajib 2FA (Google Authenticator) untuk akses admin panel.</p>
                                    </div>
                                </label>

                                <label class="flex items-start gap-3 cursor-pointer rounded-xl border border-line p-3.5">
                                    <span class="switch mt-0.5">
                                        <input type="checkbox" checked>
                                        <span class="switch-track"></span>
                                        <span class="switch-thumb"></span>
                                    </span>
                                    <div class="flex-1">
                                        <div class="text-[13px] font-semibold">Rate Limiting Login</div>
                                        <p class="text-[11.5px] text-muted">Lock akun 15 menit setelah 5x gagal login.</p>
                                    </div>
                                </label>

                                <div class="rounded-xl border border-line bg-cream/50 p-3.5">
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div>
                                            <label class="mb-1.5 block text-[12px] font-semibold">Max Login Attempt</label>
                                            <input type="number" value="5" class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] outline-none transition focus:border-brand-500">
                                        </div>
                                        <div>
                                            <label class="mb-1.5 block text-[12px] font-semibold">Lock Duration (menit)</label>
                                            <input type="number" value="15" class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] outline-none transition focus:border-brand-500">
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl border border-line bg-cream/50 p-3.5">
                                    <label class="mb-1.5 block text-[12px] font-semibold">Session Timeout (menit)</label>
                                    <input type="number" value="120" class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] outline-none transition focus:border-brand-500">
                                    <p class="mt-1.5 text-[11px] text-muted">Otomatis logout setelah tidak aktif selama durasi ini.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ===================== SECTION 7: API ===================== --}}
                    <section data-panel="api" class="settingsPanel hidden">
                        <div class="rounded-2xl border border-line bg-white">
                            <div class="border-b border-line p-5">
                                <h2 class="text-base font-bold">API & Integrasi</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Kunci API dan layanan pihak ketiga.</p>
                            </div>
                            <div class="space-y-4 p-5">

                                <div>
                                    <label class="mb-1.5 block text-[12.5px] font-semibold">API Key</label>
                                    <div class="flex gap-2">
                                        <input type="text" readonly value="pk_live_51H8xYz2AbCdEfGhIjKlMnOpQrStUv"
                                            class="w-full rounded-lg border border-line bg-cream/50 px-3 py-2.5 font-mono text-[11.5px] text-muted outline-none">
                                        <button class="shrink-0 rounded-lg bg-ink-900 px-3.5 py-2 text-[11.5px] font-semibold text-white transition hover:bg-ink-800">
                                            Copy
                                        </button>
                                        <button class="shrink-0 rounded-lg border border-line px-3.5 py-2 text-[11.5px] font-semibold transition hover:border-danger hover:text-danger">
                                            Regenerate
                                        </button>
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Google Maps API Key</label>
                                        <input type="text" placeholder="AIzaSy..." value="AIzaSyDxxx...xxx" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[12px] outline-none transition focus:border-brand-500">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">RajaOngkir API Key</label>
                                        <input type="text" placeholder="xxxxx" value="rjk_xxx_xxxxx" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[12px] outline-none transition focus:border-brand-500">
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Firebase Server Key</label>
                                        <input type="password" value="AAAA..." class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[12px] outline-none transition focus:border-brand-500">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-[12.5px] font-semibold">Midtrans Server Key</label>
                                        <input type="password" value="SB-Mid-server-xxx" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[12px] outline-none transition focus:border-brand-500">
                                    </div>
                                </div>

                                <div class="rounded-xl border border-line bg-cream/50 p-3.5">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <span class="switch mt-0.5">
                                            <input type="checkbox" checked>
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold">Sandbox Mode</div>
                                            <p class="text-[11.5px] text-muted">Gunakan test environment untuk payment gateway (Midtrans).</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ===================== SECTION 8: MAINTENANCE ===================== --}}
                    <section data-panel="maintenance" class="settingsPanel hidden">
                        <div class="rounded-2xl border border-line bg-white">
                            <div class="border-b border-line p-5">
                                <h2 class="text-base font-bold">Mode Maintenance</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Aktifkan mode maintenance untuk update sistem.</p>
                            </div>
                            <div class="space-y-4 p-5">
                                <div class="rounded-xl border border-warn/30 bg-warn/5 p-4">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <span class="switch mt-0.5">
                                            <input type="checkbox">
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold text-warn">Aktifkan Mode Maintenance</div>
                                            <p class="text-[11.5px] text-muted">Semua pengguna (kecuali admin) akan melihat halaman maintenance.</p>
                                        </div>
                                    </label>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-[12.5px] font-semibold">Pesan Maintenance</label>
                                    <textarea rows="3" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">Kami sedang melakukan pemeliharaan sistem. Silakan kembali dalam beberapa saat.</textarea>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-[12.5px] font-semibold">Perkiraan Selesai</label>
                                    <input type="datetime-local" value="2026-11-21T22:00" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500">
                                </div>

                                <div class="border-t border-line pt-4">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <span class="switch mt-0.5">
                                            <input type="checkbox" checked>
                                            <span class="switch-track"></span>
                                            <span class="switch-thumb"></span>
                                        </span>
                                        <div class="flex-1">
                                            <div class="text-[13px] font-semibold">Whitelist Admin</div>
                                            <p class="text-[11.5px] text-muted">Admin tetap bisa akses panel selama maintenance.</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- DANGER ZONE --}}
                        <div class="mt-4 rounded-2xl border-2 border-danger/30 bg-white">
                            <div class="border-b border-danger/20 p-5">
                                <h2 class="flex items-center gap-2 text-base font-bold text-danger">⚠️ Danger Zone</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Aksi berikut tidak dapat dibatalkan. Hati-hati!</p>
                            </div>
                            <div class="space-y-3 p-5">
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line p-3.5">
                                    <div>
                                        <div class="text-[13px] font-semibold">Bersihkan Cache</div>
                                        <p class="text-[11.5px] text-muted">Hapus cache aplikasi & konfigurasi.</p>
                                    </div>
                                    <button class="shrink-0 rounded-lg border border-line px-3.5 py-2 text-[11.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                                        🧹 Bersihkan
                                    </button>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line p-3.5">
                                    <div>
                                        <div class="text-[13px] font-semibold">Export Database</div>
                                        <p class="text-[11.5px] text-muted">Download backup database (.sql).</p>
                                    </div>
                                    <button class="shrink-0 rounded-lg border border-line px-3.5 py-2 text-[11.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                                        📦 Export
                                    </button>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-danger/30 bg-danger/5 p-3.5">
                                    <div>
                                        <div class="text-[13px] font-semibold text-danger">Hapus Semua Data</div>
                                        <p class="text-[11.5px] text-muted">Reset aplikasi ke kondisi kosong. Tidak bisa dibatalkan!</p>
                                    </div>
                                    <button class="shrink-0 rounded-lg bg-danger px-3.5 py-2 text-[11.5px] font-semibold text-white transition hover:bg-danger/90">
                                        🗑 Reset Data
                                    </button>
                                </div>
                            </div>
                        </div>
                    </section>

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
