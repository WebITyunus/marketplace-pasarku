<?php

use App\Models\subscribe_plans;
use Livewire\Component;

new class extends Component
{
    public function pilihPaket($planId)
    {
        $plan = subscribe_plans::query()
            ->where('is_active', true)
            ->findOrFail($planId);

        // Simpan ID paket yang dipilih
        session()->put('selected_plan_id', $plan->id);

        // Menuju halaman checkout
        return $this->redirect(
            route('detail-paket-langganan-seller', $plan->id)
        );
    }

    public function render()
    {
        $data = subscribe_plans::query()
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->get();

        return $this->view([
            'data' => $data,
        ])->layout('layouts.user');
    }
};
?>

<div>
    {{-- People find pleasure in different ways. I find it in keeping my mind clear. - Marcus Aurelius --}}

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
                    <span>Keuangan</span>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Langganan</span>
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

            {{-- heading --}}
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Paket Langganan</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Kelola dan perpanjang langganan toko kamu di Pasarku.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="hidden items-center gap-1.5 rounded-full bg-mint/10 px-3 py-1.5 text-[11.5px] font-semibold text-mint sm:inline-flex">
                        <span class="size-1.5 rounded-full bg-mint"></span> Langganan Aktif
                    </span>
                </div>
            </div>

            {{-- ===================== CURRENT PLAN BANNER ===================== --}}
            <div class="mb-4 overflow-hidden rounded-2xl border border-line bg-gradient-to-br from-ink-900 to-ink-800 p-4 text-white sm:p-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex min-w-0 items-center gap-3.5">
                        <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-white/10 text-xl backdrop-blur">💳</div>
                        <div class="min-w-0">
                            <div class="text-[10.5px] font-bold uppercase tracking-wider text-brand-400">Paket Aktif Sekarang</div>
                            <div class="mt-0.5 flex flex-wrap items-center gap-2">
                                <span class="text-base font-extrabold sm:text-lg">Paket Bulanan</span>
                                <span class="rounded-full bg-mint/20 px-2 py-0.5 text-[9.5px] font-bold text-mint">AKTIF</span>
                            </div>
                            <div class="mt-0.5 text-[11.5px] text-[#A0A0B8]">Rp 15.000 / bulan · Aktif sampai 21 Des 2026</div>
                        </div>
                    </div>

                    <div class="w-full max-w-[240px]">
                        <div class="mb-1 flex items-center justify-between text-[11px]">
                            <span class="text-[#A0A0B8]">Sisa waktu</span>
                            <span class="font-semibold">30 hari lagi</span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-full bg-white/10">
                            <div class="h-full rounded-full bg-brand-400" style="width: 68%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== SECTION HEADING + TOGGLE ===================== --}}
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold">Upgrade atau Perpanjang</h2>
                    <p class="text-[12px] text-muted">Pilih paket yang paling sesuai dengan kebutuhan toko kamu.</p>
                </div>

                {{-- toggle bulanan/tahunan --}}
                <div class="inline-flex items-center rounded-full border border-line bg-white p-1 shadow-sm">
                    <button data-period="monthly" class="periodToggle rounded-full bg-brand-500 px-3.5 py-1.5 text-[11.5px] font-bold text-white shadow-sm transition">
                        Bulanan
                    </button>
                    <button data-period="yearly" class="periodToggle rounded-full px-3.5 py-1.5 text-[11.5px] font-bold text-muted transition hover:text-ink-900">
                        Tahunan
                        <span class="ml-1 rounded-full bg-mint/15 px-1.5 py-0.5 text-[9px] font-bold text-mint">HEMAT 17%</span>
                    </button>
                </div>
            </div>


{{-- ===================== PLAN CARDS ===================== --}}
<div class="grid gap-4 lg:grid-cols-3">

    @forelse ($data as $plan)

        <div
            wire:key="plan-{{ $plan->id }}"
            class="relative flex flex-col rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.08)]"
        >

            {{-- HEADER PAKET --}}
            <div class="border-b border-line p-4 sm:p-5">

                <div class="mb-3 flex items-center gap-2.5">
                    <div class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-[#FFE4D3] to-[#FFC9A8] text-lg">
                        🚀
                    </div>

                    <div>
                        <h3 class="text-[15px] font-extrabold">
                            {{ $plan->name }}
                        </h3>

                        <p class="text-[11px] text-muted">
                            {{ $plan->description }}
                        </p>
                    </div>
                </div>

                {{-- HARGA --}}
                <div class="flex items-baseline gap-1">
                    <span class="text-sm font-bold text-ink-900">
                        Rp
                    </span>

                    <span class="text-3xl font-extrabold tracking-tight text-ink-900 sm:text-4xl">
                        {{ number_format($plan->price, 0, ',', '.') }}
                    </span>

                    <span class="text-[13px] text-muted">
                        /{{ $plan->duration_days }} hari
                    </span>
                </div>

                <p class="mt-1 text-[11.5px] text-muted">
                    @if ($plan->trial_days > 0)
                        Gratis uji coba {{ $plan->trial_days }} hari
                    @else
                        Masa aktif {{ $plan->duration_days }} hari
                    @endif
                </p>

            </div>

            {{-- FITUR PAKET --}}
            <div class="flex flex-1 flex-col p-4 sm:p-5">

                <div class="mb-3 text-[11px] font-bold uppercase tracking-wider text-muted">
                    Yang kamu dapat
                </div>

                <ul class="flex-1 space-y-2.5 text-[13px]">

                    {{-- BATAS PRODUK --}}
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-mint/10 text-[10px] font-bold text-mint">
                            ✓
                        </span>

                        @if ($plan->product_limit === null)
                            Upload produk <strong>tanpa batas</strong>
                        @else
                            Maksimal <strong>{{ $plan->product_limit }} produk</strong>
                        @endif
                    </li>

                    {{-- FITUR DARI DATABASE --}}
                    @foreach (($plan->features ?? []) as $feature)
                        <li
                            wire:key="feature-{{ $plan->id }}-{{ $loop->index }}"
                            class="flex items-start gap-2.5"
                        >
                            <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-mint/10 text-[10px] font-bold text-mint">
                                ✓
                            </span>

                            {{ $feature }}
                        </li>
                    @endforeach

                </ul>

                {{-- PILIH PAKET --}}
                <button
                    type="button"
                    wire:click="pilihPaket({{ $plan->id }})"
                    wire:loading.attr="disabled"
                    wire:target="pilihPaket({{ $plan->id }})"
                    class="mt-5 flex w-full items-center justify-center gap-2 rounded-lg border-2 border-line bg-white py-2.5 text-[12.5px] font-bold text-ink-900 transition hover:border-brand-500 hover:text-brand-500 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <span wire:loading.remove wire:target="pilihPaket({{ $plan->id }})">
                        Pilih {{ $plan->name }}
                    </span>

                    <span wire:loading wire:target="pilihPaket({{ $plan->id }})">
                        Memproses...
                    </span>
                </button>

                <p class="mt-2 text-center text-[10.5px] text-muted">
                    Pilihan paket langganan
                </p>

            </div>
        </div>

    @empty

        <div class="col-span-full rounded-2xl border border-dashed border-line bg-white p-8 text-center">

            <div class="mb-2 text-3xl">📦</div>

            <h3 class="text-sm font-bold text-ink-900">
                Belum Ada Paket Langganan
            </h3>

            <p class="mt-1 text-xs text-muted">
                Saat ini belum tersedia paket langganan yang aktif.
            </p>

        </div>

    @endforelse

</div>


            {{-- ===================== INFO KEAMANAN ===================== --}}
            <div class="mt-4 grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-line bg-white p-4">
                    <div class="mb-2 grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">🔒</div>
                    <div class="text-[13px] font-bold">Pembayaran Aman</div>
                    <p class="mt-1 text-[11.5px] leading-relaxed text-muted">
                        Transaksi diproses lewat payment gateway terpercaya.
                    </p>
                </div>
                <div class="rounded-xl border border-line bg-white p-4">
                    <div class="mb-2 grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">⏱</div>
                    <div class="text-[13px] font-bold">Aktif Otomatis</div>
                    <p class="mt-1 text-[11.5px] leading-relaxed text-muted">
                        Toko aktif dalam 1×24 jam setelah pembayaran.
                    </p>
                </div>
                <div class="rounded-xl border border-line bg-white p-4">
                    <div class="mb-2 grid size-9 place-items-center rounded-lg bg-warn/10 text-base text-warn">💬</div>
                    <div class="text-[13px] font-bold">Bantuan 24/7</div>
                    <p class="mt-1 text-[11.5px] leading-relaxed text-muted">
                        Tim support siap bantu lewat chat kapan pun.
                    </p>
                </div>
            </div>

            {{-- ===================== FAQ ===================== --}}
            <div class="mt-4 rounded-2xl border border-line bg-white p-5 sm:p-6">
                <h2 class="mb-4 text-[15px] font-extrabold">Pertanyaan Umum</h2>

                <div class="space-y-2">
                    <details class="group rounded-xl border border-line p-3.5 transition open:border-brand-500 open:bg-brand-50/30">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-[13px] font-semibold [&::-webkit-details-marker]:hidden">
                            Apakah bisa upgrade paket kapan saja?
                            <span class="text-base text-brand-500 transition group-open:rotate-45">+</span>
                        </summary>
                        <p class="mt-2 text-[12.5px] leading-relaxed text-muted">
                            Bisa. Kamu bisa upgrade dari Bulanan ke 3 Bulan atau Tahunan kapan saja. Sisa waktu diprorata otomatis.
                        </p>
                    </details>

                    <details class="group rounded-xl border border-line p-3.5 transition open:border-brand-500 open:bg-brand-50/30">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-[13px] font-semibold [&::-webkit-details-marker]:hidden">
                            Metode pembayaran apa saja yang tersedia?
                            <span class="text-base text-brand-500 transition group-open:rotate-45">+</span>
                        </summary>
                        <p class="mt-2 text-[12.5px] leading-relaxed text-muted">
                            Transfer bank (BCA/BNI/BRI/Mandiri), e-wallet (GoPay/OVO/DANA/ShopeePay), dan QRIS.
                        </p>
                    </details>

                    <details class="group rounded-xl border border-line p-3.5 transition open:border-brand-500 open:bg-brand-50/30">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-[13px] font-semibold [&::-webkit-details-marker]:hidden">
                            Apakah ada biaya tersembunyi?
                            <span class="text-base text-brand-500 transition group-open:rotate-45">+</span>
                        </summary>
                        <p class="mt-2 text-[12.5px] leading-relaxed text-muted">
                            Tidak ada. Harga yang tertera adalah final. Tidak ada komisi per transaksi atau biaya tambahan.
                        </p>
                    </details>

                    <details class="group rounded-xl border border-line p-3.5 transition open:border-brand-500 open:bg-brand-50/30">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-[13px] font-semibold [&::-webkit-details-marker]:hidden">
                            Bagaimana jika toko saya tidak aktif?
                            <span class="text-base text-brand-500 transition group-open:rotate-45">+</span>
                        </summary>
                        <p class="mt-2 text-[12.5px] leading-relaxed text-muted">
                            Jika langganan habis dan tidak diperpanjang dalam 7 hari, toko otomatis disuspend. Kamu tetap bisa aktifkan lagi dengan bayar paket baru.
                        </p>
                    </details>
                </div>
            </div>

            {{-- tips --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">💡</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Tips:</strong> Paket tahunan paling hemat — bisa menghemat hingga Rp30.000 dibanding bayar bulanan selama 12 bulan. Cocok buat kamu yang serius jualan.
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
