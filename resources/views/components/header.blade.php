    {{-- ===================== NAVBAR ===================== --}}
    <header class="sticky top-0 z-40 border-b border-line bg-cream/90 backdrop-blur-lg">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:gap-4 sm:px-6">

            {{-- logo --}}
            <a href="/" class="flex shrink-0 items-center gap-2 text-xl font-extrabold tracking-tight">
                <span class="grid size-9 place-items-center rounded-[10px] bg-gradient-to-br from-brand-500 to-brand-400 text-base text-white shadow-[0_6px_18px_rgba(255,107,53,.35)]">🛒</span>
                <span class="hidden sm:inline">Pasarku</span>
            </a>

            {{-- search (md+) --}}
            <div class="hidden flex-1 md:block">
                <div class="relative max-w-xl">
                    <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input
                        type="text"
                        placeholder="Cari barang baru, bekas, atau masih layak pakai…"
                        class="w-full rounded-xl border border-line bg-white py-2.5 pl-11 pr-4 text-sm outline-none transition placeholder:text-muted/70 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                    >
                </div>
            </div>

            {{-- actions --}}
           {{-- actions --}}
<div class="ml-auto flex items-center gap-2.5">
    <a href="#" class="hidden items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600 sm:inline-flex">
        <span>+ Jual Barang</span>
    </a>

    <button type="button" class="relative grid size-10 place-items-center rounded-xl border border-line bg-white text-lg transition hover:border-brand-500" aria-label="Chat">
        💬
    </button>

    <button type="button" class="relative grid size-10 place-items-center rounded-xl border border-line bg-white text-lg transition hover:border-brand-500" aria-label="Keranjang">
        🛒
        <span class="absolute -right-1.5 -top-1.5 grid size-5 place-items-center rounded-full bg-brand-500 text-[10px] font-bold text-white">
            3
        </span>
    </button>

    {{-- Avatar + Dropdown Akun --}}
    <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
      <button
    type="button"
    @click="open = !open"
    :aria-expanded="open"
    title="{{ Auth::user()->name ?? 'Tamu' }}"
    class="inline-flex h-10 max-w-40 items-center gap-1.5 rounded-xl bg-gradient-to-br from-ink-800 to-ink-900 px-3.5 text-xs font-semibold text-white transition hover:opacity-90"
>
    <span class="truncate"> {{ Auth::user()->name ?? 'Tamu' }}</span>
    <span class="text-[10px] text-white/70 transition-transform duration-150" :class="open ? 'rotate-180' : ''">▾</span>
</button>

        <div
            x-show="open"
            x-cloak
            @click.outside="open = false"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
            class="absolute right-0 z-50 mt-2 w-56 origin-top-right rounded-2xl border border-line bg-white p-1.5 shadow-lg"
        >
            <div class="border-b border-line px-3 py-2">
                <p class="truncate text-sm font-semibold text-ink-900">{{ Auth::user()->name ?? 'Tamu'}}</p>
                <p class="truncate text-xs text-muted">{{ Auth::user()->email ?? 'Tamu@gmail.com' }}</p>
            </div>

           <div class="mt-1 space-y-0.5">

@auth
    @if (Auth::user()->usertoko)
        {{-- Jika sudah punya toko --}}
        <a
            href="{{ route('dashboard-seller') }}"
            @click="open = false"
            class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-ink-800 transition hover:bg-brand-50 hover:text-brand-600"
        >
            <span>👤</span>
            <span>Tokoku</span>
        </a>
@endauth

    @else
        {{-- Jika belum punya toko --}}
        <a
            href="{{ route('daftar-sebagai-penjual') }}"
            @click="open = false"
            class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-ink-800 transition hover:bg-brand-50 hover:text-brand-600"
        >
            <span>🏪</span>
            <span>Daftar sebagai Penjual</span>
        </a>
    @endif

</div>
        </div>
    </div>

    @auth
         {{-- Tombol Logout --}}
    <form action="{{ route('logout') }}" method="POST" class="inline-flex">
        @csrf
        <button type="submit" class="inline-flex h-10 items-center rounded-xl border border-line bg-white px-3.5 text-xs font-semibold text-ink-800 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">
            Logout
        </button>
    </form>
    @endauth

</div>
        </div>
    </header>
