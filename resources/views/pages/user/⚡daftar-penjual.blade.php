<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    {{-- The biggest battle is the war against ignorance. - Mustafa Kemal Atatürk --}}
    <!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Jadi Penjual — Pasarku</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;

            --color-brand-50:  #FFF3EC;
            --color-brand-100: #FFE4D3;
            --color-brand-400: #FF9A5C;
            --color-brand-500: #FF6B35;
            --color-brand-600: #E85A28;

            --color-ink-900: #14142B;
            --color-ink-800: #1F1F3A;
            --color-ink-700: #2A2A48;

            --color-cream:  #FFF9F5;
            --color-line:   #F0E6DE;
            --color-muted:  #6B6B80;
            --color-mint:   #16C79A;
        }

        @layer base {
            body { @apply bg-cream text-ink-900; }
        }
    </style>
</head>

<body class="font-sans antialiased">

    {{-- ===================== NAVBAR SEDERHANA ===================== --}}
    <header class="sticky top-0 z-40 border-b border-line bg-cream/90 backdrop-blur-lg">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6">
            <a href="/" class="flex items-center gap-2 text-xl font-extrabold tracking-tight">
                <span class="grid size-9 place-items-center rounded-[10px] bg-gradient-to-br from-brand-500 to-brand-400 text-base text-white shadow-[0_6px_18px_rgba(255,107,53,.35)]">🛒</span>
                Pasarku
            </a>
            <a href="/" class="text-sm font-medium text-muted transition hover:text-brand-500">
                ← Kembali ke Beranda
            </a>
        </div>
    </header>

    {{-- ===================== HERO PEMBUKA ===================== --}}
    <section class="relative overflow-hidden border-b border-line bg-gradient-to-b from-cream to-brand-50/40">
        <div class="pointer-events-none absolute -top-24 -right-24 size-72 rounded-full bg-[radial-gradient(circle,rgba(255,107,53,.18),transparent_70%)]"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14">
            <span class="mb-3 inline-flex items-center gap-2 rounded-full bg-brand-50 px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-600">
                <span class="size-2 rounded-full bg-brand-500"></span>
                Gratis daftar · Rp15rb/bulan
            </span>
            <h1 class="max-w-2xl text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl md:text-4xl">
                Buka Toko Kamu di <span class="bg-gradient-to-br from-brand-500 to-brand-400 bg-clip-text text-transparent">Pasarku</span>
            </h1>
            <p class="mt-3 max-w-xl text-[14.5px] leading-relaxed text-muted sm:text-[15.5px]">
                Isi data toko dengan lengkap, verifikasi dalam 1×24 jam. Setelah toko aktif, kamu bisa mulai jualan barang baru, bekas, lama, atau yang masih layak pakai.
            </p>
        </div>
    </section>

    {{-- ===================== FORM + SIDEBAR ===================== --}}
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">
        <div class="grid gap-6 lg:grid-cols-[1fr_360px] lg:gap-8">

            {{-- ===================== FORM ===================== --}}
            <form
                action="{{ route('stores.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="min-w-0 space-y-5"
            >
                @csrf

                {{-- summary error --}}
                @if ($errors->any())
                    <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-red-100 text-[11px] font-bold text-red-600">!</span>
                        <div>
                            <div class="font-semibold">Ada {{ $errors->count() }} kesalahan</div>
                            <p class="mt-0.5 text-[13px] text-red-600">Silakan periksa kembali field yang ditandai merah di bawah.</p>
                        </div>
                    </div>
                @endif

                {{-- ============= 1. INFO TOKO ============= --}}
                <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
                    <div class="mb-5 flex items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-[10px] bg-gradient-to-br from-brand-500 to-brand-400 text-sm font-bold text-white shadow-[0_6px_18px_rgba(255,107,53,.25)]">1</span>
                        <div>
                            <h2 class="text-base font-bold">Info Toko</h2>
                            <p class="mt-0.5 text-[13px] text-muted">Nama toko & deskripsi singkat yang akan dilihat pembeli.</p>
                        </div>
                    </div>

                    {{-- nama --}}
                    <div class="mb-4">
                        <label for="name" class="mb-1.5 block text-sm font-semibold">
                            Nama Toko <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="255"
                            placeholder="Contoh: Rizky Gadget Store"
                            class="w-full rounded-xl border @error('name') border-red-400 bg-red-50/30 @else border-line bg-white @enderror px-4 py-3 text-[15px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                        >
                        @error('name')
                            <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- slug --}}
                    <div class="mb-4">
                        <label for="slug" class="mb-1.5 block text-sm font-semibold">
                            URL Toko <span class="text-red-500">*</span>
                        </label>
                        <div class="flex overflow-hidden rounded-xl border @error('slug') border-red-400 bg-red-50/30 @else border-line bg-white @enderror transition focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-500/15">
                            <span class="flex shrink-0 items-center border-r border-line bg-cream px-3 text-[13px] font-medium text-muted">
                                pasarku.id/toko/
                            </span>
                            <input
                                id="slug"
                                type="text"
                                name="slug"
                                value="{{ old('slug') }}"
                                required
                                maxlength="255"
                                pattern="[a-z0-9\-]+"
                                placeholder="rizky-gadget-store"
                                class="w-full bg-transparent px-3 py-3 text-[15px] placeholder:text-muted/60 outline-none"
                            >
                        </div>
                        <p class="mt-1.5 text-[12px] text-muted">Otomatis dari nama toko. Hanya huruf kecil, angka, dan tanda minus.</p>
                        @error('slug')
                            <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- deskripsi --}}
                    <div>
                        <label for="description" class="mb-1.5 block text-sm font-semibold">
                            Deskripsi Toko
                            <span class="text-[12px] font-normal text-muted">(opsional)</span>
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            maxlength="2000"
                            placeholder="Ceritakan singkat toko kamu, produk yang dijual, atau keunggulan yang bikin pembeli tertarik…"
                            class="w-full rounded-xl border @error('description') border-red-400 bg-red-50/30 @else border-line bg-white @enderror px-4 py-3 text-[15px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                        >{{ old('description') }}</textarea>
                        <div class="mt-1.5 flex items-center justify-between text-[12px] text-muted">
                            <span>Minimal 3 baris biar pembeli lebih percaya.</span>
                            <span id="descCount">0/2000</span>
                        </div>
                        @error('description')
                            <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- ============= 2. KONTAK ============= --}}
                <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
                    <div class="mb-5 flex items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-[10px] bg-gradient-to-br from-brand-500 to-brand-400 text-sm font-bold text-white shadow-[0_6px_18px_rgba(255,107,53,.25)]">2</span>
                        <div>
                            <h2 class="text-base font-bold">Kontak Toko</h2>
                            <p class="mt-0.5 text-[13px] text-muted">Nomor yang bisa dihubungi pembeli untuk transaksi & COD.</p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">

                        {{-- phone --}}
                        <div>
                            <label for="phone" class="mb-1.5 block text-sm font-semibold">
                                No. Telepon
                                <span class="text-[12px] font-normal text-muted">(opsional)</span>
                            </label>
                            <input
                                id="phone"
                                type="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                maxlength="20"
                                placeholder="021-12345678"
                                class="w-full rounded-xl border @error('phone') border-red-400 bg-red-50/30 @else border-line bg-white @enderror px-4 py-3 text-[15px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                            >
                            @error('phone')
                                <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- whatsapp --}}
                        <div>
                            <label for="whatsapp" class="mb-1.5 block text-sm font-semibold">
                                No. WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="whatsapp"
                                type="tel"
                                name="whatsapp"
                                value="{{ old('whatsapp') }}"
                                required
                                maxlength="20"
                                placeholder="08123456789"
                                class="w-full rounded-xl border @error('whatsapp') border-red-400 bg-red-50/30 @else border-line bg-white @enderror px-4 py-3 text-[15px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                            >
                            <p class="mt-1.5 text-[12px] text-muted">Pakai format Indonesia, contoh: 0812xxxx.</p>
                            @error('whatsapp')
                                <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- ============= 3. ALAMAT ============= --}}
                <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
                    <div class="mb-5 flex items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-[10px] bg-gradient-to-br from-brand-500 to-brand-400 text-sm font-bold text-white shadow-[0_6px_18px_rgba(255,107,53,.25)]">3</span>
                        <div>
                            <h2 class="text-base font-bold">Alamat Toko</h2>
                            <p class="mt-0.5 text-[13px] text-muted">Alamat fisik toko yang akan dipakai pembeli untuk COD / kirim barang.</p>
                        </div>
                    </div>

                    {{-- address --}}
                    <div class="mb-4">
                        <label for="address" class="mb-1.5 block text-sm font-semibold">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            required
                            placeholder="Nama jalan, nomor rumah, RT/RW, patokan…"
                            class="w-full rounded-xl border @error('address') border-red-400 bg-red-50/30 @else border-line bg-white @enderror px-4 py-3 text-[15px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                        >{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- district, city --}}
                    <div class="mb-4 grid gap-4 sm:grid-cols-2">

                        <div>
                            <label for="district" class="mb-1.5 block text-sm font-semibold">
                                Kecamatan <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="district"
                                type="text"
                                name="district"
                                value="{{ old('district') }}"
                                required
                                maxlength="255"
                                placeholder="Contoh: Kebayoran Baru"
                                class="w-full rounded-xl border @error('district') border-red-400 bg-red-50/30 @else border-line bg-white @enderror px-4 py-3 text-[15px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                            >
                            @error('district')
                                <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="city" class="mb-1.5 block text-sm font-semibold">
                                Kota / Kabupaten <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="city"
                                type="text"
                                name="city"
                                value="{{ old('city') }}"
                                required
                                maxlength="255"
                                placeholder="Contoh: Jakarta Selatan"
                                class="w-full rounded-xl border @error('city') border-red-400 bg-red-50/30 @else border-line bg-white @enderror px-4 py-3 text-[15px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                            >
                            @error('city')
                                <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- province --}}
                    <div>
                        <label for="province" class="mb-1.5 block text-sm font-semibold">
                            Provinsi <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="province"
                            name="province"
                            required
                            class="w-full rounded-xl border @error('province') border-red-400 bg-red-50/30 @else border-line bg-white @enderror px-4 py-3 text-[15px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                        >
                            <option value="">— Pilih Provinsi —</option>
                            @foreach (['DKI Jakarta','Jawa Barat','Jawa Tengah','Jawa Timur','Banten','DI Yogyakarta','Bali','Sumatera Utara','Sumatera Barat','Sumatera Selatan','Riau','Kalimantan Timur','Kalimantan Barat','Kalimantan Selatan','Sulawesi Selatan','Sulawesi Utara','Papua','Lainnya'] as $prov)
                                <option value="{{ $prov }}" @selected(old('province') === $prov)>{{ $prov }}</option>
                            @endforeach
                        </select>
                        @error('province')
                            <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- ============= 4. LOGO & BANNER ============= --}}
                <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
                    <div class="mb-5 flex items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-[10px] bg-gradient-to-br from-brand-500 to-brand-400 text-sm font-bold text-white shadow-[0_6px_18px_rgba(255,107,53,.25)]">4</span>
                        <div>
                            <h2 class="text-base font-bold">Logo & Banner</h2>
                            <p class="mt-0.5 text-[13px] text-muted">Bikin toko kamu lebih menonjol. Bisa diubah nanti dari dashboard.</p>
                        </div>
                    </div>

                    {{-- logo --}}
                    <div class="mb-5">
                        <label class="mb-1.5 block text-sm font-semibold">
                            Logo Toko
                            <span class="text-[12px] font-normal text-muted">(opsional, JPG/PNG, max 2MB)</span>
                        </label>
                        <div class="flex items-center gap-4">
                            <div id="logoPreview" class="grid size-20 shrink-0 place-items-center overflow-hidden rounded-xl border-2 border-dashed border-line bg-cream text-2xl text-muted">
                                🖼️
                            </div>
                            <div class="min-w-0 flex-1">
                                <label for="logo" class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-line bg-white px-3.5 py-2 text-[13px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                                    <span>📁</span> Pilih Logo
                                </label>
                                <input id="logo" type="file" name="logo" accept="image/*" class="hidden">
                                <p class="mt-1.5 text-[12px] text-muted">Rasio 1:1 direkomendasikan (mis. 512×512px).</p>
                                @error('logo')
                                    <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- banner --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold">
                            Banner Toko
                            <span class="text-[12px] font-normal text-muted">(opsional, JPG/PNG, max 4MB)</span>
                        </label>
                        <div id="bannerPreview" class="grid h-28 w-full place-items-center overflow-hidden rounded-xl border-2 border-dashed border-line bg-cream text-3xl text-muted sm:h-32">
                            🌄
                        </div>
                        <div class="mt-2 flex items-center gap-3">
                            <label for="banner" class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-line bg-white px-3.5 py-2 text-[13px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                                <span>📁</span> Pilih Banner
                            </label>
                            <input id="banner" type="file" name="banner" accept="image/*" class="hidden">
                            <p class="text-[12px] text-muted">Rasio 4:1 direkomendasikan (mis. 1200×300px).</p>
                        </div>
                        @error('banner')
                            <p class="mt-1.5 text-[12.5px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- ============= AGREEMENT + SUBMIT ============= --}}
                <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
                    <label class="flex cursor-pointer items-start gap-3 text-[13.5px] leading-relaxed">
                        <input
                            type="checkbox"
                            name="terms"
                            required
                            class="mt-0.5 size-4 shrink-0 rounded border-line accent-brand-500 focus:ring-brand-500/30"
                        >
                        <span class="text-ink-800/90">
                            Saya menyatakan data toko yang saya isi adalah benar, dan saya setuju dengan
                            <a href="#" class="font-semibold text-brand-500 hover:text-brand-600">Syarat & Ketentuan</a> serta
                            <a href="#" class="font-semibold text-brand-500 hover:text-brand-600">Kebijakan Penjual</a> Pasarku.
                        </span>
                    </label>

                    <button
                        type="submit"
                        class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-6 py-3.5 text-[15px] font-semibold text-white shadow-[0_8px_22px_rgba(255,107,53,.35)] transition hover:-translate-y-0.5 hover:bg-brand-600 active:translate-y-0"
                    >
                        Kirim Pendaftaran Toko →
                    </button>
                    <p class="mt-3 text-center text-[12px] text-muted">
                        Gratis daftar sekarang · Bayar Rp15.000/bulan setelah toko diverifikasi
                    </p>
                </section>

            </form>

            {{-- ===================== SIDEBAR ===================== --}}
            <aside class="space-y-4 lg:sticky lg:top-20 lg:self-start">

                {{-- biaya --}}
                <div class="rounded-2xl border border-line bg-gradient-to-br from-ink-900 to-ink-800 p-5 text-white">
                    <div class="mb-3 flex items-center gap-2 text-[12px] font-semibold text-brand-400">
                        <span>💰</span> BIAYA SEWA
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span class="text-sm font-bold">Rp</span>
                        <span class="text-3xl font-extrabold">15.000</span>
                        <span class="text-sm text-[#A0A0B8]">/bulan</span>
                    </div>
                    <p class="mt-2 text-[12.5px] leading-relaxed text-[#A0A0B8]">
                        Cuma Rp15rb/bulan, tanpa komisi per transaksi. Bisa berhenti kapan saja.
                    </p>
                </div>

                {{-- benefit --}}
                <div class="rounded-2xl border border-line bg-white p-5">
                    <h3 class="mb-3 text-sm font-bold">Yang Kamu Dapat</h3>
                    <ul class="space-y-2.5 text-[13px]">
                        <li class="flex items-center gap-2.5">
                            <span class="grid size-5 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[10px] font-bold text-mint">✓</span>
                            Upload produk tanpa batas
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="grid size-5 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[10px] font-bold text-mint">✓</span>
                            Jual semua kondisi barang
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="grid size-5 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[10px] font-bold text-mint">✓</span>
                            Chat langsung dengan pembeli
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="grid size-5 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[10px] font-bold text-mint">✓</span>
                            Dashboard & statistik penjualan
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="grid size-5 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[10px] font-bold text-mint">✓</span>
                            Tanpa komisi per transaksi
                        </li>
                    </ul>
                </div>

                {{-- alur setelah daftar --}}
                <div class="rounded-2xl border border-line bg-white p-5">
                    <h3 class="mb-3 text-sm font-bold">Setelah Mendaftar</h3>
                    <ol class="space-y-3 text-[13px]">
                        <li class="flex gap-3">
                            <span class="grid size-6 shrink-0 place-items-center rounded-full bg-brand-50 text-[11px] font-bold text-brand-600">1</span>
                            <div>
                                <div class="font-semibold">Verifikasi Admin</div>
                                <p class="text-[12px] text-muted">Biasanya 1×24 jam kerja.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="grid size-6 shrink-0 place-items-center rounded-full bg-brand-50 text-[11px] font-bold text-brand-600">2</span>
                            <div>
                                <div class="font-semibold">Aktivasi Langganan</div>
                                <p class="text-[12px] text-muted">Bayar Rp15rb/bulan untuk aktifkan toko.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="grid size-6 shrink-0 place-items-center rounded-full bg-brand-50 text-[11px] font-bold text-brand-600">3</span>
                            <div>
                                <div class="font-semibold">Upload Produk Pertama</div>
                                <p class="text-[12px] text-muted">Toko siap menerima pesanan!</p>
                            </div>
                        </li>
                    </ol>
                </div>

                {{-- bantuan --}}
                <div class="rounded-2xl border border-line bg-cream p-4 text-[12.5px] text-muted">
                    <div class="mb-1.5 flex items-center gap-1.5 font-semibold text-ink-900">
                        <span>💬</span> Butuh bantuan?
                    </div>
                    <p class="leading-relaxed">
                        Hubungi tim kami via
                        <a href="#" class="font-semibold text-brand-500 hover:text-brand-600">WhatsApp</a>
                        atau
                        <a href="#" class="font-semibold text-brand-500 hover:text-brand-600">Pusat Bantuan</a>.
                    </p>
                </div>

            </aside>
        </div>
    </main>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="border-t border-line bg-white py-6">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 text-[13px] text-muted sm:px-6">
            <span>© 2026 Pasarku. All rights reserved.</span>
            <div class="flex gap-5">
                <a href="#" class="transition hover:text-brand-500">Syarat</a>
                <a href="#" class="transition hover:text-brand-500">Privasi</a>
            </div>
        </div>
    </footer>

    <script>
        // ============ AUTO SLUG ============
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        let slugEdited  = false;

        // kalau sudah ada old value slug, anggap user pernah edit
        if (slugInput.value) slugEdited = true;

        nameInput.addEventListener('input', () => {
            if (slugEdited) return;
            slugInput.value = nameInput.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });

        slugInput.addEventListener('input', () => {
            slugEdited = true;
            // sanitize live
            slugInput.value = slugInput.value
                .toLowerCase()
                .replace(/[^a-z0-9-]/g, '')
                .replace(/-+/g, '-');
        });

        // ============ CHAR COUNTER DESKRIPSI ============
        const desc = document.getElementById('description');
        const descCount = document.getElementById('descCount');
        function updateCount() {
            descCount.textContent = `${desc.value.length}/2000`;
        }
        desc.addEventListener('input', updateCount);
        updateCount();

        // ============ PREVIEW LOGO ============
        const logoInput   = document.getElementById('logo');
        const logoPreview = document.getElementById('logoPreview');
        logoInput.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                logoPreview.innerHTML = `<img src="${ev.target.result}" alt="Logo" class="h-full w-full object-cover">`;
                logoPreview.classList.remove('border-dashed', 'text-muted');
            };
            reader.readAsDataURL(file);
        });

        // ============ PREVIEW BANNER ============
        const bannerInput   = document.getElementById('banner');
        const bannerPreview = document.getElementById('bannerPreview');
        bannerInput.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                bannerPreview.innerHTML = `<img src="${ev.target.result}" alt="Banner" class="h-full w-full object-cover">`;
                bannerPreview.classList.remove('border-dashed', 'text-muted');
            };
            reader.readAsDataURL(file);
        });
    </script>

</body>
</html>
</div>
