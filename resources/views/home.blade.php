<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Pasarku — Jual Barang Baru & Bekas Cuma Rp15rb/Bulan</title>

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

<!-- Tailwind CSS 4 (browser build) -->
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<style type="text/tailwindcss">
  @theme {
    --font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;

    --color-brand-50:  #FFF3EC;
    --color-brand-100: #FFE4D3;
    --color-brand-500: #FF6B35;
    --color-brand-600: #E85A28;
    --color-brand-400: #FF9A5C;

    --color-ink-900: #14142B;
    --color-ink-800: #1F1F3A;
    --color-ink-700: #2A2A48;
    --color-ink-600: #0F0F22;

    --color-cream:  #FFF9F5;
    --color-line:   #F0E6DE;
    --color-muted:  #6B6B80;
    --color-mint:   #16C79A;

    --animate-float: float 3s ease-in-out infinite;
    --animate-dot: pulseDot 1.8s ease-in-out infinite;

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50%      { transform: translateY(-10px); }
    }
    @keyframes pulseDot {
      0%, 100% { opacity: 1;   transform: scale(1); }
      50%      { opacity: .5;  transform: scale(1.4); }
    }
  }

  @layer base {
    body { @apply bg-cream text-ink-900; }
  }
</style>
</head>

<body class="font-sans antialiased">

<!-- ================= NAVBAR ================= -->
<header class="sticky top-0 z-50 border-b border-line bg-cream/85 backdrop-blur-lg">
<div class="mx-auto flex h-18 max-w-7xl items-center justify-between gap-4 px-6">
  {{-- Logo --}}
  <a href="#" class="flex shrink-0 items-center gap-2.5 text-[22px] font-extrabold tracking-tight text-ink-900">
    <span class="grid size-9.5 place-items-center rounded-[11px] bg-gradient-to-br from-brand-500 to-brand-400 text-lg text-white shadow-[0_6px_18px_rgba(255,107,53,.35)]">
      🛒
    </span>
    <span>Pasarku</span>
  </a>

  {{-- Navigasi Utama --}}
  <nav id="navLinks" class="hidden items-center gap-7 text-[15px] font-medium md:flex">
    <a href="#kategori" class="text-muted transition hover:text-brand-500">Kategori</a>
    <a href="#fitur" class="text-muted transition hover:text-brand-500">Keunggulan</a>
    <a href="#cara" class="text-muted transition hover:text-brand-500">Cara Kerja</a>
    <a href="#harga" class="text-muted transition hover:text-brand-500">Harga</a>
    <a href="#faq" class="text-muted transition hover:text-brand-500">FAQ</a>
  </nav>

  {{-- Aksi Kanan --}}
  <div class="hidden shrink-0 items-center gap-2.5 md:flex">
    <a
      href="{{ route('home') }}"
      class="inline-flex items-center rounded-xl border border-line bg-white px-4 py-2.5 text-sm font-semibold text-ink-800 transition hover:border-brand-400 hover:bg-brand-50 hover:text-brand-600"
    >
      Jual & Beli
    </a>

    <a
      href="{{ route('login') }}"
      class="inline-flex items-center rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-[0_8px_22px_rgba(255,107,53,.35)] transition hover:-translate-y-0.5 hover:bg-brand-600"
    >
      Mulai Jualan
    </a>
  </div>

  {{-- Tombol Mobile --}}
  <button
    id="menuToggle"
    type="button"
    class="grid size-10 place-items-center rounded-xl text-2xl text-ink-900 transition hover:bg-brand-50 md:hidden"
    aria-label="Menu"
  >
    ☰
  </button>
</div>

  <!-- mobile nav -->
  <div id="mobileNav" class="hidden border-t border-line bg-white px-6 py-5 md:hidden">
    <nav class="flex flex-col gap-4 text-[15px] font-medium text-muted">
      <a href="#kategori" class="hover:text-brand-500">Kategori</a>
      <a href="#fitur"    class="hover:text-brand-500">Keunggulan</a>
      <a href="#cara"     class="hover:text-brand-500">Cara Kerja</a>
      <a href="#harga"    class="hover:text-brand-500">Harga</a>
      <a href="#faq"      class="hover:text-brand-500">FAQ</a>
      <a href="{{ route('login') }}" class="mt-2 rounded-xl bg-brand-500 px-5 py-3 text-center font-semibold text-white">Mulai Jualan</a>
      <a href="{{ route('home') }}" class="mt-2 rounded-xl bg-brand-500 px-5 py-3 text-center font-semibold text-white">Halaman Jual+Beli Barang</a>
    </nav>
  </div>
</header>

<!-- ================= HERO ================= -->
<section class="relative overflow-hidden py-14 md:py-20">
  <div class="pointer-events-none absolute -top-30 -right-30 size-[460px] rounded-full bg-[radial-gradient(circle,rgba(255,107,53,.18),transparent_70%)]"></div>

  <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-[1.1fr_.9fr]">
    <!-- copy -->
    <div>
      <span class="mb-5.5 inline-flex items-center gap-2 rounded-full bg-brand-50 px-4 py-2 text-[13px] font-semibold text-brand-600">
        <span class="size-2 animate-dot rounded-full bg-brand-500"></span>
        Cuma Rp15.000 / bulan
      </span>

      <h1 class="text-[clamp(34px,4.5vw,58px)] font-extrabold leading-[1.08] tracking-[-1.5px]">
        Jual Barang <span class="bg-gradient-to-br from-brand-500 to-brand-400 bg-clip-text text-transparent">Baru, Bekas,</span><br/>
        atau Masih Layak Pakai
      </h1>

      <p class="mt-5.5 mb-8 max-w-[520px] text-[18px] text-muted">
        Pasarku adalah marketplace tempat kamu bisa menjual apa saja — dari barang baru, bekas,
        lama, sampai yang masih bisa dipakai. Daftar sekali, bayar Rp15rb/bulan,
        langsung bisa jualan tanpa batas!
      </p>

      <div class="mb-9 flex flex-wrap gap-3.5">
        <a href="#harga" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-6 py-3.5 text-[15px] font-semibold text-white shadow-[0_8px_22px_rgba(255,107,53,.35)] transition hover:-translate-y-0.5 hover:bg-brand-600">
          Daftar Sekarang →
        </a>
        <a href="#cara" class="inline-flex items-center gap-2 rounded-xl border-[1.5px] border-line px-6 py-3.5 text-[15px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
          Lihat Cara Kerja
        </a>
      </div>

      <div class="flex flex-wrap gap-9">
        <div>
          <div class="text-[26px] font-extrabold">12.500+</div>
          <div class="text-[13px] text-muted">Penjual Aktif</div>
        </div>
        <div>
          <div class="text-[26px] font-extrabold">85 Ribu</div>
          <div class="text-[13px] text-muted">Produk Terjual</div>
        </div>
        <div>
          <div class="text-[26px] font-extrabold">4.9/5</div>
          <div class="text-[13px] text-muted">Rating Pengguna</div>
        </div>
      </div>
    </div>

    <!-- visual -->
    <div class="relative mx-auto w-full max-w-[400px]">
      <div class="-rotate-2 rounded-[22px] border border-line bg-white p-4 shadow-[0_25px_60px_rgba(20,20,43,.12)]">
        <div class="mb-3.5 grid h-50 place-items-center rounded-[14px] bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-6xl">📱</div>
        <h4 class="text-base font-bold">iPhone 12 Pro — 128GB</h4>
        <div class="text-xl font-extrabold text-brand-500">Rp 6.500.000</div>
        <span class="mt-2 inline-block rounded-full bg-[#E8FFF8] px-2.5 py-1 text-[11px] font-bold text-mint">✓ Masih Layak Pakai</span>
      </div>

      <div class="absolute -top-4 -left-6 flex animate-float items-center gap-2.5 rounded-[14px] border border-line bg-white px-4 py-3 text-[13px] font-semibold shadow-[0_15px_40px_rgba(20,20,43,.12)]">
        <span class="grid size-8.5 place-items-center rounded-[10px] bg-[#E8FFF8] text-base text-mint">✓</span>
        Transaksi Aman
      </div>
      <div class="absolute -right-4 -bottom-5 flex animate-float items-center gap-2.5 rounded-[14px] border border-line bg-white px-4 py-3 text-[13px] font-semibold shadow-[0_15px_40px_rgba(20,20,43,.12)] [animation-delay:.8s]">
        <span class="grid size-8.5 place-items-center rounded-[10px] bg-brand-50 text-base text-brand-500">💰</span>
        Rp15rb / bulan
      </div>
    </div>
  </div>
</section>

<!-- ================= KATEGORI ================= -->
<section id="kategori" class="py-16 md:py-24">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto mb-14 max-w-2xl text-center">
      <div class="mb-3 text-sm font-bold uppercase tracking-[1.5px] text-brand-500">Kategori Populer</div>
      <h2 class="text-[clamp(28px,3.5vw,42px)] font-extrabold leading-tight tracking-[-1px]">Jual Apa Aja Bisa di Sini</h2>
      <p class="mt-4 text-[17px] text-muted">Dari barang elektronik sampai perkakas lama yang masih bisa dipakai — semua punya nilai jual.</p>
    </div>

    <div class="grid grid-cols-2 gap-4.5 sm:grid-cols-3 lg:grid-cols-4">
      <div class="cursor-pointer rounded-2xl border border-line bg-white p-7 text-center transition hover:-translate-y-1.5 hover:border-transparent hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3 text-4xl">📱</div><h4 class="text-[15px] font-bold">Elektronik</h4><span class="text-xs text-muted">HP, laptop, TV</span>
      </div>
      <div class="cursor-pointer rounded-2xl border border-line bg-white p-7 text-center transition hover:-translate-y-1.5 hover:border-transparent hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3 text-4xl">👕</div><h4 class="text-[15px] font-bold">Fashion</h4><span class="text-xs text-muted">Pakaian & aksesoris</span>
      </div>
      <div class="cursor-pointer rounded-2xl border border-line bg-white p-7 text-center transition hover:-translate-y-1.5 hover:border-transparent hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3 text-4xl">🪑</div><h4 class="text-[15px] font-bold">Furnitur</h4><span class="text-xs text-muted">Kursi, meja, lemari</span>
      </div>
      <div class="cursor-pointer rounded-2xl border border-line bg-white p-7 text-center transition hover:-translate-y-1.5 hover:border-transparent hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3 text-4xl">🏍️</div><h4 class="text-[15px] font-bold">Kendaraan</h4><span class="text-xs text-muted">Motor & sparepart</span>
      </div>
      <div class="cursor-pointer rounded-2xl border border-line bg-white p-7 text-center transition hover:-translate-y-1.5 hover:border-transparent hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3 text-4xl">📚</div><h4 class="text-[15px] font-bold">Buku</h4><span class="text-xs text-muted">Baru & bekas</span>
      </div>
      <div class="cursor-pointer rounded-2xl border border-line bg-white p-7 text-center transition hover:-translate-y-1.5 hover:border-transparent hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3 text-4xl">🔧</div><h4 class="text-[15px] font-bold">Perkakas</h4><span class="text-xs text-muted">Alat & tools</span>
      </div>
      <div class="cursor-pointer rounded-2xl border border-line bg-white p-7 text-center transition hover:-translate-y-1.5 hover:border-transparent hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3 text-4xl">🧸</div><h4 class="text-[15px] font-bold">Mainan</h4><span class="text-xs text-muted">Anak & koleksi</span>
      </div>
      <div class="cursor-pointer rounded-2xl border border-line bg-white p-7 text-center transition hover:-translate-y-1.5 hover:border-transparent hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3 text-4xl">🏠</div><h4 class="text-[15px] font-bold">Rumah Tangga</h4><span class="text-xs text-muted">Dapur & dekorasi</span>
      </div>
    </div>
  </div>
</section>

<!-- ================= FITUR ================= -->
<section id="fitur" class="bg-ink-900 py-16 text-white md:py-24">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto mb-14 max-w-2xl text-center">
      <div class="mb-3 text-sm font-bold uppercase tracking-[1.5px] text-brand-400">Kenapa Pasarku?</div>
      <h2 class="text-[clamp(28px,3.5vw,42px)] font-extrabold leading-tight tracking-[-1px]">Keunggulan Jualan di Pasarku</h2>
      <p class="mt-4 text-[17px] text-[#A0A0B8]">Bukan sekadar marketplace biasa — kami bikin jualan kamu lebih gampang dan cuan.</p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <div class="rounded-2xl border border-ink-700 bg-ink-800 p-8 transition hover:-translate-y-1.5 hover:border-brand-500">
        <div class="mb-5 grid size-13 place-items-center rounded-[14px] bg-gradient-to-br from-brand-500 to-brand-400 text-2xl">💸</div>
        <h3 class="mb-2.5 text-[19px] font-bold">Biaya Super Murah</h3>
        <p class="text-[14.5px] text-[#A0A0B8]">Cuma Rp15.000/bulan, kamu sudah bisa upload produk tanpa batas. Jauh lebih hemat dibanding platform lain.</p>
      </div>
      <div class="rounded-2xl border border-ink-700 bg-ink-800 p-8 transition hover:-translate-y-1.5 hover:border-brand-500">
        <div class="mb-5 grid size-13 place-items-center rounded-[14px] bg-gradient-to-br from-brand-500 to-brand-400 text-2xl">📦</div>
        <h3 class="mb-2.5 text-[19px] font-bold">Semua Kondisi Diterima</h3>
        <p class="text-[14.5px] text-[#A0A0B8]">Barang baru, bekas, lama, atau masih bisa dipakai — semua punya pembeli. Nggak ada aturan ribet.</p>
      </div>
      <div class="rounded-2xl border border-ink-700 bg-ink-800 p-8 transition hover:-translate-y-1.5 hover:border-brand-500">
        <div class="mb-5 grid size-13 place-items-center rounded-[14px] bg-gradient-to-br from-brand-500 to-brand-400 text-2xl">🔒</div>
        <h3 class="mb-2.5 text-[19px] font-bold">Transaksi Aman</h3>
        <p class="text-[14.5px] text-[#A0A0B8]">Sistem pembayaran aman dan verifikasi penjual membuat pembeli lebih percaya dan transaksi lancar.</p>
      </div>
      <div class="rounded-2xl border border-ink-700 bg-ink-800 p-8 transition hover:-translate-y-1.5 hover:border-brand-500">
        <div class="mb-5 grid size-13 place-items-center rounded-[14px] bg-gradient-to-br from-brand-500 to-brand-400 text-2xl">🚀</div>
        <h3 class="mb-2.5 text-[19px] font-bold">Tampil dalam Hitungan Detik</h3>
        <p class="text-[14.5px] text-[#A0A0B8]">Upload produk cepat, langsung muncul di feed. Banyak pembeli yang siap beli barang kamu hari ini.</p>
      </div>
      <div class="rounded-2xl border border-ink-700 bg-ink-800 p-8 transition hover:-translate-y-1.5 hover:border-brand-500">
        <div class="mb-5 grid size-13 place-items-center rounded-[14px] bg-gradient-to-br from-brand-500 to-brand-400 text-2xl">💬</div>
        <h3 class="mb-2.5 text-[19px] font-bold">Chat Langsung</h3>
        <p class="text-[14.5px] text-[#A0A0B8]">Diskusi produk dengan pembeli secara real-time. Nego harga lebih mudah, closing lebih cepat.</p>
      </div>
      <div class="rounded-2xl border border-ink-700 bg-ink-800 p-8 transition hover:-translate-y-1.5 hover:border-brand-500">
        <div class="mb-5 grid size-13 place-items-center rounded-[14px] bg-gradient-to-br from-brand-500 to-brand-400 text-2xl">📊</div>
        <h3 class="mb-2.5 text-[19px] font-bold">Dashboard Penjual</h3>
        <p class="text-[14.5px] text-[#A0A0B8]">Pantau produk, pesanan, dan pendapatan dalam satu dashboard yang mudah dipakai.</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= CARA KERJA ================= -->
<section id="cara" class="py-16 md:py-24">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto mb-14 max-w-2xl text-center">
      <div class="mb-3 text-sm font-bold uppercase tracking-[1.5px] text-brand-500">Cara Kerja</div>
      <h2 class="text-[clamp(28px,3.5vw,42px)] font-extrabold leading-tight tracking-[-1px]">Mulai Jualan dalam 3 Langkah</h2>
      <p class="mt-4 text-[17px] text-muted">Nggak perlu ribet. Daftar, bayar, upload — langsung jualan.</p>
    </div>

    <div class="grid gap-10 sm:grid-cols-3">
      <div class="text-center">
        <div class="mx-auto mb-5 grid size-16 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-[26px] font-extrabold text-white shadow-[0_10px_30px_rgba(255,107,53,.35)]">1</div>
        <h3 class="mb-2 text-lg font-bold">Daftar Akun</h3>
        <p class="mx-auto max-w-[280px] text-[14.5px] text-muted">Buat akun penjual gratis dalam 1 menit. Cukup email dan nomor HP.</p>
      </div>
      <div class="text-center">
        <div class="mx-auto mb-5 grid size-16 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-[26px] font-extrabold text-white shadow-[0_10px_30px_rgba(255,107,53,.35)]">2</div>
        <h3 class="mb-2 text-lg font-bold">Bayar Rp15rb/Bulan</h3>
        <p class="mx-auto max-w-[280px] text-[14.5px] text-muted">Aktifkan akun penjual dengan biaya sewa aplikasi cuma Rp15.000 per bulan.</p>
      </div>
      <div class="text-center">
        <div class="mx-auto mb-5 grid size-16 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-[26px] font-extrabold text-white shadow-[0_10px_30px_rgba(255,107,53,.35)]">3</div>
        <h3 class="mb-2 text-lg font-bold">Upload & Jualan</h3>
        <p class="mx-auto max-w-[280px] text-[14.5px] text-muted">Foto barang, pasang harga, dan mulai terima pesanan dari pembeli.</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= HARGA ================= -->
<section id="harga" class="bg-gradient-to-b from-cream to-[#FFF0E6] py-16 md:py-24">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto mb-14 max-w-2xl text-center">
      <div class="mb-3 text-sm font-bold uppercase tracking-[1.5px] text-brand-500">Harga</div>
      <h2 class="text-[clamp(28px,3.5vw,42px)] font-extrabold leading-tight tracking-[-1px]">Satu Harga, Semua Fitur</h2>
      <p class="mt-4 text-[17px] text-muted">Nggak ada biaya tersembunyi. Bayar bulanan, berhenti kapan saja.</p>
    </div>

    <div class="relative mx-auto max-w-[480px] rounded-3xl border border-line bg-white p-9 text-center shadow-[0_25px_70px_rgba(255,107,53,.15)] md:p-11">
      <div class="absolute -top-4 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-brand-500 px-5.5 py-2 text-[13px] font-bold text-white shadow-[0_8px_20px_rgba(255,107,53,.35)]">
        Paling Hemat 🔥
      </div>

      <div class="text-lg font-bold text-muted">Sewa Aplikasi Marketplace</div>

      <div class="my-4.5 flex items-start justify-center gap-1">
        <span class="mt-2 text-[22px] font-bold">Rp</span>
        <span class="text-6xl leading-none font-extrabold">15.000</span>
        <span class="mb-2.5 self-end text-base text-muted">/bulan</span>
      </div>

      <p class="mb-7 text-[14.5px] text-muted">Berlaku untuk semua jenis barang — baru, bekas, lama, maupun yang masih bisa dipakai.</p>

      <ul class="mb-8 text-left">
        <li class="flex items-center gap-3 border-b border-dashed border-line py-3 text-[15px]">
          <span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[13px] font-bold text-mint">✓</span>
          Upload produk tanpa batas
        </li>
        <li class="flex items-center gap-3 border-b border-dashed border-line py-3 text-[15px]">
          <span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[13px] font-bold text-mint">✓</span>
          Jual barang baru, bekas & lama
        </li>
        <li class="flex items-center gap-3 border-b border-dashed border-line py-3 text-[15px]">
          <span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[13px] font-bold text-mint">✓</span>
          Chat langsung dengan pembeli
        </li>
        <li class="flex items-center gap-3 border-b border-dashed border-line py-3 text-[15px]">
          <span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[13px] font-bold text-mint">✓</span>
          Dashboard & statistik penjualan
        </li>
        <li class="flex items-center gap-3 py-3 text-[15px]">
          <span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#E8FFF8] text-[13px] font-bold text-mint">✓</span>
          Tanpa biaya komisi per transaksi
        </li>
      </ul>

      <a href="{{ route('home') }}" class="flex w-full justify-center rounded-xl bg-brand-500 px-6 py-4 text-base font-semibold text-white shadow-[0_8px_22px_rgba(255,107,53,.35)] transition hover:-translate-y-0.5 hover:bg-brand-600">
        Daftar Sekarang →
      </a>
            <a href="{{ route('register') }}" class="flex w-full justify-center rounded-xl bg-brand-500 px-6 py-4 text-base font-semibold text-white shadow-[0_8px_22px_rgba(255,107,53,.35)] transition hover:-translate-y-0.5 hover:bg-brand-600">
        Halaman Beli+Jual →
      </a>
      <p class="mt-4 text-[13px] text-muted">Bisa berhenti kapan saja · Tanpa kontrak</p>
    </div>
  </div>
</section>

<!-- ================= TESTIMONI ================= -->
<section class="py-16 md:py-24">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto mb-14 max-w-2xl text-center">
      <div class="mb-3 text-sm font-bold uppercase tracking-[1.5px] text-brand-500">Testimoni</div>
      <h2 class="text-[clamp(28px,3.5vw,42px)] font-extrabold leading-tight tracking-[-1px]">Kata Mereka yang Sudah Jualan</h2>
      <p class="mt-4 text-[17px] text-muted">Ribuan penjual sudah membuktikan. Sekarang giliran kamu.</p>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
      <div class="rounded-2xl border border-line bg-white p-7.5 transition hover:-translate-y-1 hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3.5 text-base tracking-[2px] text-[#FFB800]">★★★★★</div>
        <p class="mb-5 text-[15px] italic">"Barang bekas di rumah akhirnya laku semua. Cuma bayar 15rb sebulan, tapi hasilnya jutaan. Worth it banget!"</p>
        <div class="flex items-center gap-3">
          <div class="grid size-11 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 font-bold text-white">RA</div>
          <div><h5 class="text-[15px] font-bold">Rizky Ananda</h5><span class="text-[13px] text-muted">Penjual Elektronik</span></div>
        </div>
      </div>
      <div class="rounded-2xl border border-line bg-white p-7.5 transition hover:-translate-y-1 hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3.5 text-base tracking-[2px] text-[#FFB800]">★★★★★</div>
        <p class="mb-5 text-[15px] italic">"Awalnya ragu jual perkakas lama, ternyata banyak yang cari. Prosesnya gampang, dashboard-nya juga jelas."</p>
        <div class="flex items-center gap-3">
          <div class="grid size-11 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 font-bold text-white">SW</div>
          <div><h5 class="text-[15px] font-bold">Siti Wulandari</h5><span class="text-[13px] text-muted">Penjual Perkakas</span></div>
        </div>
      </div>
      <div class="rounded-2xl border border-line bg-white p-7.5 transition hover:-translate-y-1 hover:shadow-[0_10px_40px_rgba(20,20,43,.08)]">
        <div class="mb-3.5 text-base tracking-[2px] text-[#FFB800]">★★★★★</div>
        <p class="mb-5 text-[15px] italic">"Yang paling saya suka, nggak ada potongan komisi. Harga jual full masuk kantong. Recommended!"</p>
        <div class="flex items-center gap-3">
          <div class="grid size-11 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 font-bold text-white">BP</div>
          <div><h5 class="text-[15px] font-bold">Budi Prasetyo</h5><span class="text-[13px] text-muted">Penjual Furnitur</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section id="faq" class="pb-16 md:pb-24">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto mb-14 max-w-2xl text-center">
      <div class="mb-3 text-sm font-bold uppercase tracking-[1.5px] text-brand-500">FAQ</div>
      <h2 class="text-[clamp(28px,3.5vw,42px)] font-extrabold leading-tight tracking-[-1px]">Pertanyaan yang Sering Ditanya</h2>
    </div>

    <div class="mx-auto max-w-3xl space-y-3.5">
      <details class="group rounded-[14px] border border-line bg-white open:border-brand-500 open:shadow-[0_10px_30px_rgba(255,107,53,.1)]">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5.5 text-[15.5px] font-semibold [&::-webkit-details-marker]:hidden">
          Apakah benar cuma bayar Rp15.000 per bulan?
          <span class="text-xl font-bold text-brand-500 transition group-open:rotate-45">+</span>
        </summary>
        <p class="px-5.5 pb-5 text-[14.5px] text-muted">Betul. Biaya sewa aplikasi marketplace hanya Rp15.000/bulan tanpa biaya tersembunyi dan tanpa komisi per transaksi.</p>
      </details>

      <details class="group rounded-[14px] border border-line bg-white open:border-brand-500 open:shadow-[0_10px_30px_rgba(255,107,53,.1)]">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5.5 text-[15.5px] font-semibold [&::-webkit-details-marker]:hidden">
          Barang apa saja yang boleh dijual?
          <span class="text-xl font-bold text-brand-500 transition group-open:rotate-45">+</span>
        </summary>
        <p class="px-5.5 pb-5 text-[14.5px] text-muted">Semua barang legal: baru, bekas, lama, maupun yang masih bisa dipakai. Selama bukan barang terlarang, boleh dijual.</p>
      </details>

      <details class="group rounded-[14px] border border-line bg-white open:border-brand-500 open:shadow-[0_10px_30px_rgba(255,107,53,.1)]">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5.5 text-[15.5px] font-semibold [&::-webkit-details-marker]:hidden">
          Bagaimana cara pembayarannya?
          <span class="text-xl font-bold text-brand-500 transition group-open:rotate-45">+</span>
        </summary>
        <p class="px-5.5 pb-5 text-[14.5px] text-muted">Pembayaran bisa via transfer bank, e-wallet, atau QRIS. Akun otomatis aktif setelah pembayaran terkonfirmasi.</p>
      </details>

      <details class="group rounded-[14px] border border-line bg-white open:border-brand-500 open:shadow-[0_10px_30px_rgba(255,107,53,.1)]">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5.5 text-[15.5px] font-semibold [&::-webkit-details-marker]:hidden">
          Bisa berhenti langganan kapan saja?
          <span class="text-xl font-bold text-brand-500 transition group-open:rotate-45">+</span>
        </summary>
        <p class="px-5.5 pb-5 text-[14.5px] text-muted">Bisa. Tidak ada kontrak jangka panjang. Kamu bisa berhenti kapan saja dan akun tetap tersimpan.</p>
      </details>

      <details class="group rounded-[14px] border border-line bg-white open:border-brand-500 open:shadow-[0_10px_30px_rgba(255,107,53,.1)]">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5.5 text-[15.5px] font-semibold [&::-webkit-details-marker]:hidden">
          Apakah ada batas jumlah produk yang diupload?
          <span class="text-xl font-bold text-brand-500 transition group-open:rotate-45">+</span>
        </summary>
        <p class="px-5.5 pb-5 text-[14.5px] text-muted">Tidak ada batas. Selama langganan aktif, kamu bebas upload produk sebanyak yang kamu mau.</p>
      </details>
    </div>
  </div>
</section>

<!-- ================= CTA FINAL ================= -->
<section class="pb-16 md:pb-24">
  <div class="mx-auto max-w-7xl px-6">
    <div class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-ink-900 to-ink-800 px-6 py-14 text-center text-white md:px-10 md:py-18">
      <div class="pointer-events-none absolute -top-20 -right-20 size-75 rounded-full bg-[radial-gradient(circle,rgba(255,107,53,.35),transparent_70%)]"></div>

      <h2 class="relative text-[clamp(28px,3.5vw,42px)] font-extrabold leading-tight tracking-[-1px]">Siap Ubah Barang Nganggur Jadi Cuan?</h2>
      <p class="relative mx-auto mt-4 mb-8 max-w-[520px] text-[#A0A0B8]">Gabung bersama 12.500+ penjual lainnya. Mulai dari Rp15.000/bulan dan jualan tanpa batas.</p>
      <a href="#harga" class="relative inline-flex items-center gap-2 rounded-xl bg-brand-500 px-6 py-3.5 text-[15px] font-semibold text-white shadow-[0_8px_22px_rgba(255,107,53,.35)] transition hover:-translate-y-0.5 hover:bg-brand-600">
        Mulai Jualan Sekarang →
      </a>
    </div>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-ink-600 py-15 text-[#A0A0B8]">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mb-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr]">
      <div>
        <div class="mb-4 flex items-center gap-2.5 text-[22px] font-extrabold tracking-tight text-white">
          <span class="grid size-9.5 place-items-center rounded-[11px] bg-gradient-to-br from-brand-500 to-brand-400 text-lg">🛒</span>
          Pasarku
        </div>
        <p class="max-w-[280px] text-sm">Marketplace jual beli barang baru, bekas, lama, dan yang masih bisa dipakai. Cuma Rp15rb/bulan.</p>
      </div>
      <div>
        <h5 class="mb-4.5 text-[15px] font-bold text-white">Produk</h5>
        <a href="#fitur" class="mb-3 block text-sm transition hover:text-brand-500">Keunggulan</a>
        <a href="#harga" class="mb-3 block text-sm transition hover:text-brand-500">Harga</a>
        <a href="#cara" class="mb-3 block text-sm transition hover:text-brand-500">Cara Kerja</a>
      </div>
      <div>
        <h5 class="mb-4.5 text-[15px] font-bold text-white">Bantuan</h5>
        <a href="#faq" class="mb-3 block text-sm transition hover:text-brand-500">FAQ</a>
        <a href="#" class="mb-3 block text-sm transition hover:text-brand-500">Pusat Bantuan</a>
        <a href="#" class="mb-3 block text-sm transition hover:text-brand-500">Hubungi Kami</a>
      </div>
      <div>
        <h5 class="mb-4.5 text-[15px] font-bold text-white">Legal</h5>
        <a href="#" class="mb-3 block text-sm transition hover:text-brand-500">Syarat & Ketentuan</a>
        <a href="#" class="mb-3 block text-sm transition hover:text-brand-500">Kebijakan Privasi</a>
      </div>
    </div>

    <div class="flex flex-wrap justify-between gap-4 border-t border-ink-700 pt-6.5 text-[13.5px]">
      <span>© 2026 Pasarku. All rights reserved.</span>
      <span>Dibuat dengan ❤️ untuk para penjual Indonesia</span>
    </div>
  </div>
</footer>

<script>
  const menuToggle = document.getElementById('menuToggle');
  const mobileNav  = document.getElementById('mobileNav');
  menuToggle.addEventListener('click', () => mobileNav.classList.toggle('hidden'));
  mobileNav.querySelectorAll('a').forEach(a =>
    a.addEventListener('click', () => mobileNav.classList.add('hidden'))
  );
</script>

</body>
</html>
