
<aside
    id="sidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col overflow-hidden border-r border-line bg-white transition-transform duration-300 ease-out lg:translate-x-0"
>
    {{-- HEADER --}}
    <div class="shrink-0 border-b border-line bg-white px-5 py-4">
        <div class="flex items-center justify-between">
            <a href="{{ route('dashboard') }}"
                wire:navigate
                class="flex items-center gap-2 text-lg font-extrabold tracking-tight">

                <span class="grid size-9 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-400 text-white shadow-[0_6px_18px_rgba(255,107,53,.25)]">
                    <span class="text-lg">🛒</span>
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
            ADMIN PANEL
        </div>
    </div>

    {{-- NAVIGATION --}}
    <nav class="flex-1 space-y-1 overflow-y-auto overscroll-contain p-3 scrollbar-thin">

        {{-- UTAMA --}}
        <div class="px-2 pt-2 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-muted/70">
            Utama
        </div>

        <a
            href="{{ route('dashboard') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('dashboard'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('dashboard'),
            ])
        >
            <span @class([
                'grid size-7 place-items-center rounded-md text-sm',
                'bg-brand-500 text-white' => request()->routeIs('dashboard'),
                'bg-cream' => !request()->routeIs('dashboard'),
            ])>
                📊
            </span>
            Dashboard
        </a>

        <a
            href="{{ route('manajemen-toko') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('manajemen-toko'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('manajemen-toko'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">🏪</span>
            Manajemen Toko

            <span class="ml-auto rounded-full bg-warn/10 px-2 py-0.5 text-[10.5px] font-bold text-warn">
                12
            </span>
        </a>

        <a
            href="{{ route('list-pengguna') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('list-pengguna'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('list-pengguna'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">👥</span>
            Pengguna
        </a>

        <a
            href="{{ route('list-produk') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('list-produk'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('list-produk'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">📦</span>
            Listing Barang
        </a>

        {{-- KATALOG --}}
        <div class="px-2 pt-4 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-muted/70">
            Katalog
        </div>

        <a
            href="{{ route('list-kategori') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('list-kategori'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('list-kategori'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">🏷️</span>
            Kategori
        </a>

        <a
            href="{{ route('list-merek') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('list-merek'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('list-merek'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">🔖</span>
            Merek
        </a>

        {{-- LANGGANAN --}}
        <div class="px-2 pt-4 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-muted/70">
            Langganan
        </div>

        <a
            href="{{ route('paket-langganan') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('paket-langganan'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('paket-langganan'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">💳</span>
            Paket Langganan
        </a>

        <a
            href="{{ route('pembayaran') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('pembayaran'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('pembayaran'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">🧾</span>
            Pembayaran
        </a>

        {{-- MONITORING --}}
        <div class="px-2 pt-4 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-muted/70">
            Monitoring
        </div>

        <a
            href="{{ route('statistik') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('statistik'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('statistik'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">📈</span>
            Statistik
        </a>

        <a
           href="{{ route('laporan') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('laporan'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('laporan'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">🚩</span>
            Laporan
        </a>

        <a
           href="{{ route('activity-loq') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('activity-log'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('activity-log'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">📋</span>
            Activity Log
        </a>

        {{-- SISTEM --}}
        <div class="px-2 pt-4 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-muted/70">
            Sistem
        </div>

        <a
           href="{{ route('pengaturan-aplikasi') }}"
            wire:navigate
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
                'bg-brand-50 font-semibold text-brand-600' => request()->routeIs('pengaturan-aplikasi'),
                'font-medium text-ink-800 hover:bg-cream' => !request()->routeIs('pengaturan-aplikasi'),
            ])
        >
            <span class="grid size-7 place-items-center rounded-md bg-cream text-sm">⚙️</span>
            Pengaturan
        </a>

    </nav>

    {{-- ADMIN PROFILE --}}
    <div class="shrink-0 border-t border-line bg-white p-3">
        <div class="flex items-center gap-2.5 rounded-xl bg-cream p-2.5">

            <div class="grid size-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-400 text-[11px] font-bold text-white">
                {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
            </div>

            <div class="min-w-0 flex-1">
                <div class="truncate text-[13px] font-bold text-ink-900">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </div>

                <div class="truncate text-[11px] text-muted">
                    {{ auth()->user()->email ?? 'admin@creativecode.id' }}
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="grid size-8 place-items-center rounded-lg text-base text-muted transition hover:bg-white hover:text-brand-500"
                    title="Logout"
                    aria-label="Logout"
                >
                    ⏻
                </button>
            </form>
        </div>
    </div>
</aside>
