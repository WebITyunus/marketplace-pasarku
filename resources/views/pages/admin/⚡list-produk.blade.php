<?php

use App\Models\Listing;
use Livewire\Component;

new class extends Component
{
public $search = '';

public function render()
{
    $data = Listing::query();

    if ($this->search) {
        $data->where('name', 'like', '%' . $this->search . '%');
    }

    $produk = $data->latest()->paginate(10);
    $totalproduk = $produk->count();
    return $this->view([
        'produk' => $produk
    ])->layout('layouts.admin');
}
};
?>

<div>
    {{-- We must ship. - Taylor Otwell --}}


    {{-- ===================== OVERLAY (MOBILE) ===================== --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden" onclick="closeSidebar()"></div>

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
                    <span class="font-semibold text-ink-900">Produk</span>
                </div>

                <div class="ml-auto hidden md:block">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" placeholder="Cari produk, toko…"
                            class="w-64 rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                    </div>
                </div>

                <div class="ml-auto flex items-center gap-2 md:ml-0">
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
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Daftar Produk</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Kelola semua produk yang dijual di Pasarku.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] font-semibold transition hover:border-brand-500 hover:text-brand-500">
                        📥 Export
                    </button>
                    <button class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-[13px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
                        <span class="text-base leading-none">+</span> Tambah Produk
                    </button>
                </div>
            </div>

            {{-- ===================== SUMMARY CARDS ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Produk</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">8.432</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">📦</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Aktif Dijual</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-mint">8.102</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">✓</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Pending Review</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-warn">218</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-warn/10 text-base text-warn">⏳</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Ditolak / Nonaktif</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-danger">112</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-danger/10 text-base text-danger">🚫</span>
                    </div>
                </div>
            </div>

            {{-- ===================== FILTER BAR ===================== --}}
            <div class="mb-4 rounded-2xl border border-line bg-white p-3 sm:p-4">
                <form action="#" method="GET">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto_auto_auto]">

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                            </svg>
                            <input type="text" name="q" placeholder="Cari nama produk, SKU, atau toko…"
                                class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        </div>

                        {{-- kategori --}}
                        <select name="category" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Kategori</option>
                            <option>Elektronik</option>
                            <option>Fashion</option>
                            <option>Furnitur</option>
                            <option>Kendaraan</option>
                            <option>Buku</option>
                            <option>Perkakas</option>
                            <option>Mainan</option>
                            <option>Rumah Tangga</option>
                        </select>

                        {{-- kondisi --}}
                        <select name="condition" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Kondisi</option>
                            <option value="new">Baru</option>
                            <option value="used">Bekas</option>
                            <option value="usable">Masih Layak Pakai</option>
                        </select>

                        {{-- status --}}
                        <select name="status" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="pending">Pending</option>
                            <option value="rejected">Ditolak</option>
                            <option value="sold">Terjual</option>
                            <option value="inactive">Nonaktif</option>
                        </select>

                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-brand-600 sm:flex-none">
                                Terapkan
                            </button>
                            <a href="#" class="grid place-items-center rounded-lg border border-line px-3 py-2 text-[13px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ===================== BULK ACTION + COUNT ===================== --}}
            <div class="mb-3 flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2 text-[12.5px] text-muted">
                    <span>Menampilkan</span>
                    <strong class="font-bold text-ink-900">1–10</strong>
                    <span>dari</span>
                    <strong class="font-bold text-ink-900">8.432</strong>
                    <span>produk</span>
                </div>

                <div id="bulkActions" class="ml-auto hidden items-center gap-2">
                    <span class="text-[12.5px] font-semibold text-ink-900"><span id="selectedCount">0</span> dipilih</span>
                    <button class="rounded-lg bg-mint px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-mint/90">✓ Aktifkan</button>
                    <button class="rounded-lg bg-warn px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-warn/90">⏸ Nonaktifkan</button>
                    <button class="rounded-lg bg-danger px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-danger/90">🗑 Hapus</button>
                </div>
            </div>

            {{-- ===================== TABLE ===================== --}}
            <div class="overflow-hidden rounded-2xl border border-line bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-line bg-cream/50">
                            <tr class="text-[11.5px] font-bold uppercase tracking-wider text-muted">
                                <th class="w-10 px-3 py-3 sm:px-4">
                                    <input type="checkbox" id="selectAll" class="size-4 rounded border-line accent-brand-500">
                                </th>
                                <th class="px-3 py-3 sm:px-4">Produk</th>
                                <th class="hidden px-3 py-3 md:table-cell">Toko</th>
                                <th class="hidden px-3 py-3 lg:table-cell">Kategori</th>
                                <th class="px-3 py-3">Harga</th>
                                <th class="hidden px-3 py-3 sm:table-cell">Kondisi</th>
                                <th class="px-3 py-3">Status</th>
                                <th class="hidden px-3 py-3 lg:table-cell">Tanggal</th>
                                <th class="px-3 py-3 text-right sm:px-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-line">

                            {{-- ROW 1: aktif, bekas --}}
                            @forelse ($produk as $p )
                                                        <tr class="transition hover:bg-cream/30">
                                <td class="px-3 py-3 sm:px-4">
                                    <input type="checkbox" class="rowCheck size-4 rounded border-line accent-brand-500">
                                </td>
                                <td class="px-3 py-3 sm:px-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-xl">📱</div>
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">{{ $p->name ?? '' }}</div>
                                            <div class="truncate text-[11px] text-muted">{{ $p->name ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-3 py-3 md:table-cell">
                                    <a href="#" class="text-[12px] font-medium text-brand-500 hover:text-brand-600">Rizky Gadget Store</a>
                                </td>
                                <td class="hidden px-3 py-3 lg:table-cell">
                                    <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[10.5px] font-bold text-brand-600">Elektronik</span>
                                </td>
                                <td class="px-3 py-3 text-[12.5px] font-bold text-brand-500">Rp 6.500.000</td>
                                <td class="hidden px-3 py-3 sm:table-cell">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2 py-0.5 text-[10.5px] font-bold text-brand-600">Bekas</span>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10.5px] font-bold text-mint">
                                        <span class="size-1.5 rounded-full bg-mint"></span> Aktif
                                    </span>
                                </td>
                                <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">3 hari lalu</td>
                                <td class="px-3 py-3 text-right sm:px-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Detail">👁️</button>
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500" title="Edit">✏️</button>
                                        <button class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-warn hover:text-warn" title="Nonaktifkan">⏸</button>
                                    </div>
                                </td>
                            </tr>
                            @empty

                            @endforelse



                        </tbody>
                    </table>
                </div>

                {{-- ===================== PAGINATION ===================== --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-4 py-3">
                    <div class="text-[12px] text-muted">
                        Halaman <strong class="text-ink-900">1</strong> dari <strong class="text-ink-900">844</strong>
                    </div>
                    <nav class="flex items-center gap-1" aria-label="Pagination">
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500" disabled>‹</button>
                        <button class="grid size-8 place-items-center rounded-lg bg-brand-500 text-[12px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">1</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">2</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">3</button>
                        <span class="px-1 text-[12px] text-muted">…</span>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">844</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">›</button>
                    </nav>
                </div>
            </div>

            {{-- info tambahan --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Tips:</strong> Produk dengan status <em>Pending</em> perlu ditinjau sebelum tampil di marketplace. Gunakan bulk action atau tombol <em>Approve</em> di baris untuk menyetujui banyak produk sekaligus.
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
