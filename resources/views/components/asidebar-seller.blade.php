
<aside
    id="sidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col overflow-hidden border-r border-line bg-white transition-transform duration-300 ease-out lg:translate-x-0"
>
    {{-- HEADER --}}
    <div class="shrink-0 border-b border-line bg-white px-5 py-4">
        <div class="flex items-center justify-between">
            <a href="#" class="flex items-center gap-2 text-lg font-extrabold tracking-tight">
                <span class="grid size-9 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-400 text-white shadow-[0_6px_18px_rgba(255,107,53,.25)]">
                    🛒
                </span>
                <span class="text-ink-900">
                    Creative<span class="text-brand-500">Code</span>
                </span>
            </a>

            <button
                type="button"
                onclick="closeSidebar()"
                class="grid size-8 place-items-center rounded-lg border border-line text-sm text-muted transition hover:border-brand-500 hover:text-brand-500 lg:hidden"
                aria-label="Tutup sidebar"
            >
                ✕
            </button>
        </div>

        <div class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-[10.5px] font-bold text-brand-600">
            <span class="size-1.5 rounded-full bg-brand-500"></span>
            SELLER PANEL
        </div>
    </div>

    {{-- NAVIGATION --}}
    <nav class="flex-1 space-y-1 overflow-y-auto overscroll-contain p-3 scrollbar-thin">

        {{-- UTAMA --}}
        <div class="px-2 pt-2 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-muted/70">
            Utama
        </div>

        <a href="{{ route('dashboard-seller') }}" wire:navigate @class([
            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
            'bg-brand-50 font-semibold text-brand-600' => false,
            'font-medium text-ink-800 hover:bg-cream' => true,
        ])>
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">📊</span>
            Dashboard
        </a>

        <a href="{{ route('toko-saya') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium text-ink-800 transition hover:bg-cream">
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">🏪</span>
            Toko Saya
        </a>

        {{-- KELOLA BARANG --}}
        <div class="px-2 pt-4 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-muted/70">
            Kelola Barang
        </div>

        <a href="{{ route('listing-barang') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium text-ink-800 transition hover:bg-cream">
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">📦</span>
            Listing Barang
        </a>

                <a href="{{ route('penjualan') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium text-ink-800 transition hover:bg-cream">
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">📦</span>
            Listing Penjualan Barang
        </a>

        <a href="{{ route('kategori') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium text-ink-800 transition hover:bg-cream">
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">🏷️</span>
            Kategori
        </a>

        <a href="{{ route('brands') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium text-ink-800 transition hover:bg-cream">
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">🔖</span>
            Merek
        </a>

        {{-- LANGGANAN --}}
        <div class="px-2 pt-4 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-muted/70">
            Langganan
        </div>

        <a href="{{ route('paket-langganan-seller') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium text-ink-800 transition hover:bg-cream">
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">💳</span>
            Paket Langganan
        </a>

        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium text-ink-800 transition hover:bg-cream">
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">🧾</span>
            Riwayat Pembayaran
        </a>

        {{-- LAINNYA --}}
        <div class="px-2 pt-4 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-muted/70">
            Lainnya
        </div>

        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium text-ink-800 transition hover:bg-cream">
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">📈</span>
            Statistik Toko
        </a>

        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium text-ink-800 transition hover:bg-cream">
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">⚙️</span>
            Pengaturan Akun
        </a>

    </nav>

    {{-- SELLER PROFILE --}}
    <div class="shrink-0 border-t border-line bg-white p-3">
        <div class="flex items-center gap-2.5 rounded-xl bg-cream p-2.5">

            <div class="grid size-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-[11px] font-bold text-white">
                {{ strtoupper(substr(auth()->user()->name ?? 'SL', 0, 2)) }}
            </div>

            <div class="min-w-0 flex-1">
                <div class="truncate text-[13px] font-bold text-ink-900">
                    {{ auth()->user()->name ?? 'Seller' }}
                </div>

                <div class="truncate text-[11px] text-muted">
                    {{ auth()->user()->email ?? 'seller@email.com' }}
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="grid size-8 place-items-center rounded-lg text-base text-muted transition hover:bg-white hover:text-brand-500"
                    title="Logout"
                >
                    ⏻
                </button>
            </form>
        </div>
    </div>
</aside>
