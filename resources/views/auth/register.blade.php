<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Pasarku</title>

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

<body class="font-sans antialiased min-h-screen lg:grid lg:grid-cols-2">

    {{-- ===================== PANEL KIRI (BRAND) ===================== --}}
    <aside class="relative hidden overflow-hidden bg-gradient-to-br from-ink-900 to-ink-800 p-12 text-white lg:flex lg:flex-col lg:justify-between">

        {{-- glow --}}
        <div class="pointer-events-none absolute -top-24 -right-24 size-[420px] rounded-full bg-[radial-gradient(circle,rgba(255,107,53,.35),transparent_70%)]"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 size-[360px] rounded-full bg-[radial-gradient(circle,rgba(255,154,92,.20),transparent_70%)]"></div>

        {{-- logo --}}
        <a href="/" class="relative flex items-center gap-2.5 text-[22px] font-extrabold tracking-tight">
            <span class="grid size-9.5 place-items-center rounded-[11px] bg-gradient-to-br from-brand-500 to-brand-400 text-lg shadow-[0_6px_18px_rgba(255,107,53,.35)]">🛒</span>
            Pasarku
        </a>

        {{-- headline --}}
        <div class="relative max-w-md">
            <span class="mb-5 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-[13px] font-semibold text-brand-100 backdrop-blur">
                <span class="size-2 rounded-full bg-brand-400"></span>
                Gratis daftar · Rp15rb/bulan
            </span>

            <h1 class="text-4xl font-extrabold leading-[1.1] tracking-[-1px] xl:text-5xl">
                Mulai Jualan
                <span class="bg-gradient-to-br from-brand-400 to-brand-500 bg-clip-text text-transparent">Hari Ini,</span>
                Cuan Hari Ini Juga
            </h1>

            <p class="mt-5 text-[15.5px] leading-relaxed text-[#A0A0B8]">
                Buat akun sekali, upload barang baru, bekas, lama, atau yang masih bisa dipakai. Bayar Rp15rb/bulan, jualan tanpa batas.
            </p>

            {{-- benefit list --}}
            <ul class="mt-9 space-y-3.5">
                <li class="flex items-center gap-3 text-[14.5px] text-[#C7C7D6]">
                    <span class="grid size-6 shrink-0 place-items-center rounded-full bg-brand-500/15 text-[12px] font-bold text-brand-400">✓</span>
                    Upload produk tanpa batas
                </li>
                <li class="flex items-center gap-3 text-[14.5px] text-[#C7C7D6]">
                    <span class="grid size-6 shrink-0 place-items-center rounded-full bg-brand-500/15 text-[12px] font-bold text-brand-400">✓</span>
                    Jual semua kondisi barang
                </li>
                <li class="flex items-center gap-3 text-[14.5px] text-[#C7C7D6]">
                    <span class="grid size-6 shrink-0 place-items-center rounded-full bg-brand-500/15 text-[12px] font-bold text-brand-400">✓</span>
                    Tanpa komisi per transaksi
                </li>
                <li class="flex items-center gap-3 text-[14.5px] text-[#C7C7D6]">
                    <span class="grid size-6 shrink-0 place-items-center rounded-full bg-brand-500/15 text-[12px] font-bold text-brand-400">✓</span>
                    Berhenti kapan saja, tanpa kontrak
                </li>
            </ul>
        </div>

        {{-- footer kecil --}}
        <p class="relative text-[13px] text-[#6B6B80]">© 2026 Pasarku. All rights reserved.</p>
    </aside>

    {{-- ===================== PANEL KANAN (FORM) ===================== --}}
    <main class="flex min-h-screen items-center justify-center px-6 py-12 lg:px-12">

        <div class="w-full max-w-md">

            {{-- logo mobile --}}
            <a href="/" class="mb-8 flex items-center gap-2.5 text-[22px] font-extrabold tracking-tight lg:hidden">
                <span class="grid size-9.5 place-items-center rounded-[11px] bg-gradient-to-br from-brand-500 to-brand-400 text-lg text-white shadow-[0_6px_18px_rgba(255,107,53,.35)]">🛒</span>
                Pasarku
            </a>

            {{-- heading --}}
            <div class="mb-8">
                <h2 class="text-3xl font-extrabold tracking-[-.5px]">Buat Akun Baru ✨</h2>
                <p class="mt-2 text-[15px] text-muted">Daftar gratis dalam 1 menit, mulai jualan hari ini juga.</p>
            </div>

            {{-- error --}}
            @if ($errors->any())
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-red-100 text-[11px] font-bold text-red-600">!</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                {{-- nama --}}
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-ink-900">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="Nama kamu"
                        class="w-full rounded-xl border border-line bg-white px-4 py-3.5 text-[15px] text-ink-900 placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                    >
                </div>

                {{-- email --}}
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-ink-900">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="kamu@email.com"
                        class="w-full rounded-xl border border-line bg-white px-4 py-3.5 text-[15px] text-ink-900 placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                    >
                </div>

                {{-- password --}}
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-ink-900">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border border-line bg-white px-4 py-3.5 text-[15px] text-ink-900 placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                    >
                </div>

                {{-- konfirmasi password --}}
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-ink-900">Konfirmasi Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        placeholder="Ulangi password kamu"
                        class="w-full rounded-xl border border-line bg-white px-4 py-3.5 text-[15px] text-ink-900 placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                    >
                </div>

                {{-- submit --}}
                <button
                    type="submit"
                    class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-6 py-3.5 text-[15px] font-semibold text-white shadow-[0_8px_22px_rgba(255,107,53,.35)] transition hover:-translate-y-0.5 hover:bg-brand-600 active:translate-y-0"
                >
                    Daftar Sekarang →
                </button>

                {{-- tos note --}}
                <p class="pt-1 text-center text-[12.5px] leading-relaxed text-muted">
                    Dengan mendaftar, kamu setuju dengan
                    <a href="#" class="font-semibold text-brand-500 hover:text-brand-600">Syarat & Ketentuan</a>
                    serta
                    <a href="#" class="font-semibold text-brand-500 hover:text-brand-600">Kebijakan Privasi</a>
                    kami.
                </p>
            </form>

            {{-- divider --}}
            <div class="my-7 flex items-center gap-3 text-xs font-medium text-muted">
                <span class="h-px flex-1 bg-line"></span>
                atau
                <span class="h-px flex-1 bg-line"></span>
            </div>

            {{-- login --}}
            <p class="text-center text-sm text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-brand-500 hover:text-brand-600">
                    Login di sini
                </a>
            </p>

            {{-- info biaya --}}
            <div class="mt-8 flex items-center justify-center gap-2 rounded-xl border border-line bg-brand-50/60 px-4 py-3 text-[13px] font-medium text-brand-600">
                <span>💰</span>
                Daftar <strong class="font-bold">gratis</strong> · Sewa cuma <strong class="font-bold">Rp15.000 / bulan</strong>
            </div>

        </div>
    </main>

</body>
</html>
