<?php

use App\Models\Categories;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public $sub;

    public function mount($sub)
    {
        // Ambil kategori utama berdasarkan ID
        $this->sub = Categories::findOrFail($sub);
    }

    public function render()
    {
        // Ambil subkategori berdasarkan parent_id
        $subkategori = Categories::query()
            ->where('parent_id', $this->sub->id)
            ->latest()
            ->paginate(10);

        return $this->view([
            'subkategori' => $subkategori,
        ])->layout('layouts.admin');
    }
};
?>


<div>
    {{-- Smile, breathe, and go slowly. - Thich Nhat Hanh --}}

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
                    <span class="font-semibold text-ink-900">List Sub Kategori</span>
                </div>

                <div class="ml-auto hidden md:block">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" placeholder="Cari invoice, penjual…"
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

            {{-- ===================== SUMMARY CARDS ===================== --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Pendapatan</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">Rp 18,7jt</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">💰</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 12,4%</span>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Menunggu Verifikasi</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-warn">8</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-warn/10 text-base text-warn">⏳</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-warn/10 px-1.5 py-0.5 font-bold text-warn">5 baru</span>
                        <span class="text-muted">hari ini</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Terverifikasi</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-mint">1.248</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">✓</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-[11.5px]">
                        <span class="rounded-full bg-mint/10 px-1.5 py-0.5 font-bold text-mint">▲ 8,1%</span>
                        <span class="text-muted">vs bulan lalu</span>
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
                            <input type="text" name="q" placeholder="Cari invoice, penjual, atau toko…"
                                class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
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
                    <strong class="font-bold text-ink-900">1.268</strong>
                    <span>Sub Kategori</span>
                </div>


            </div>

            {{-- ===================== TABLE ===================== --}}
            <div class="overflow-hidden rounded-2xl border border-line bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
<thead class="border-b border-line bg-cream/50">
    <tr class="text-left text-[11.5px] font-bold tracking-wider text-muted uppercase">
        <th class="w-10 px-3 py-3 sm:px-4">
            <input type="checkbox" id="selectAll" class="size-4 rounded border-line accent-brand-500">
        </th>
        <th class="px-3 py-3 sm:px-4">Subkategori & Deskripsi</th>
        <th class="px-3 py-3">Slug</th>
        <th class="hidden px-3 py-3 md:table-cell">Kategori Induk</th>
        <th class="hidden px-3 py-3 text-right lg:table-cell">Parent ID</th>
        <th class="px-3 py-3">Status</th>
        <th class="hidden px-3 py-3 lg:table-cell">Dibuat</th>
        <th class="hidden px-3 py-3 xl:table-cell">Diperbarui</th>
        <th class="px-3 py-3 text-right sm:px-4">Aksi</th>
    </tr>
</thead>

                        <tbody class="divide-y divide-line">

                            {{-- ROW 1: pending --}}
@foreach ($subkategori as $sub)
    @php
        $initials = collect(explode(' ', trim($sub->name ?? 'SK')))
            ->filter()
            ->take(2)
            ->map(fn ($word) => strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    @endphp
    <tr class="transition hover:bg-cream/30">
        {{-- Checkbox --}}
        <td class="px-3 py-3 sm:px-4">
            <input
                type="checkbox"
                value="{{ $sub->id }}"
                class="rowCheck size-4 rounded border-line accent-brand-500"
            >
        </td>

        {{-- Nama & Deskripsi Subkategori --}}
        <td class="px-3 py-3 sm:px-4">
            <div class="text-[12.5px] font-bold text-ink-900">
                {{ $sub->name }}
            </div>
            <div class="line-clamp-1 max-w-xs text-[11px] text-muted">
                {{ $sub->description ?: 'Tidak ada deskripsi' }}
            </div>
        </td>

        {{-- Avatar Inisial & Slug --}}
        <td class="px-3 py-3">
            <div class="flex items-center gap-2">
                <div class="grid size-8 shrink-0 place-items-center rounded-full bg-linear-to-br from-[#D4E4FF] to-[#A5C7FF] text-[10px] font-bold text-white">
                    {{ $initials ?: 'SK' }}
                </div>
                <div class="min-w-0">
                    <div class="truncate font-mono text-[12px] font-medium text-brand-500">
                        {{ $sub->slug }}
                    </div>
                    <div class="truncate text-[11px] text-muted">
                        ID: {{ $sub->id }}
                    </div>
                </div>
            </div>
        </td>

        {{-- Kategori Induk (parent_id) --}}
        <td class="hidden px-3 py-3 md:table-cell">
            <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-0.5 text-[10.5px] font-semibold text-brand-600">
                {{ $sub->parent?->name ?? ($sub->parent_id ? 'Parent #' . $sub->parent_id : 'Tanpa Induk') }}
            </span>
        </td>

        {{-- ID Parent --}}
        <td class="hidden px-3 py-3 text-right font-mono text-[12px] text-muted lg:table-cell">
            {{ $sub->parent_id ?? '-' }}
        </td>

        {{-- Status Aktif (is_active) --}}
        <td class="px-3 py-3">
            @if ($sub->is_active)
                <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10.5px] font-bold text-mint">
                    <span class="size-1.5 rounded-full bg-mint"></span> Aktif
                </span>
            @else
                <span class="inline-flex items-center gap-1 rounded-full bg-danger/10 px-2 py-0.5 text-[10.5px] font-bold text-danger">
                    <span class="size-1.5 rounded-full bg-danger"></span> Nonaktif
                </span>
            @endif
        </td>

        {{-- Tanggal Dibuat (created_at) --}}
        <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">
            {{ $sub->created_at?->diffForHumans() ?? '-' }}
        </td>

        {{-- Tanggal Diperbarui (updated_at) --}}
        <td class="hidden px-3 py-3 text-[12px] text-muted xl:table-cell">
            {{ $sub->updated_at?->format('d M Y') ?? '-' }}
        </td>

        {{-- Aksi --}}
        <td class="px-3 py-3 text-right sm:px-4">
            <div class="flex items-center justify-end gap-1">
                @if ($sub->is_active)
                    <button
                        type="button"
                        wire:click="toggleStatus({{ $sub->id }})"
                        class="rounded-md bg-warn/10 px-2 py-1 text-[11px] font-semibold text-warn transition hover:bg-warn hover:text-white"
                    >
                        Nonaktifkan
                    </button>
                @else
                    <button
                        type="button"
                        wire:click="toggleStatus({{ $sub->id }})"
                        class="rounded-md bg-mint/10 px-2 py-1 text-[11px] font-semibold text-mint transition hover:bg-mint hover:text-white"
                    >
                        Aktifkan
                    </button>
                @endif

                <button
                    type="button"
                    wire:click="editSubkategori({{ $sub->id }})"
                    class="rounded-md bg-brand-50 px-2 py-1 text-[11px] font-semibold text-brand-600 transition hover:bg-brand-500 hover:text-white"
                >
                    Edit
                </button>

                <button
                    type="button"
                    wire:click="deleteSubkategori({{ $sub->id }})"
                    class="rounded-md bg-danger/10 px-2 py-1 text-[11px] font-semibold text-danger transition hover:bg-danger hover:text-white"
                >
                    Hapus
                </button>
            </div>
        </td>
    </tr>
@endforeach




                        </tbody>
                    </table>
                </div>

                {{-- ===================== PAGINATION ===================== --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-4 py-3">
                    <div class="text-[12px] text-muted">
                        Halaman <strong class="text-ink-900">1</strong> dari <strong class="text-ink-900">127</strong>
                    </div>
                    <nav class="flex items-center gap-1" aria-label="Pagination">
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500" disabled>‹</button>
                        <button class="grid size-8 place-items-center rounded-lg bg-brand-500 text-[12px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">1</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">2</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">3</button>
                        <span class="px-1 text-[12px] text-muted">…</span>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium transition hover:border-brand-500 hover:text-brand-500">127</button>
                        <button class="grid size-8 place-items-center rounded-lg border border-line bg-white text-[12px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">›</button>
                    </nav>
                </div>
            </div>

            {{-- info tambahan --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Tips:</strong> Klik thumbnail bukti untuk preview. Verifikasi pembayaran akan otomatis mengaktifkan langganan toko selama periode paket. Tolak pembayaran jika bukti tidak valid atau nominal tidak sesuai.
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

    {{-- ===================== MODAL PREVIEW BUKTI ===================== --}}
    <div
        id="proofModal"
        class="fixed inset-0 z-[60] hidden bg-ink-900/70 backdrop-blur-sm"
        onclick="if(event.target===this) closeProof()"
    >
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">

                {{-- header --}}
                <div class="flex items-center justify-between border-b border-line px-5 py-3.5">
                    <div>
                        <h3 class="text-base font-bold">Bukti Pembayaran</h3>
                        <p class="mt-0.5 text-[12px] text-muted" id="proofInvoice">#PAY-2026-0842</p>
                    </div>
                    <button onclick="closeProof()" class="grid size-8 place-items-center rounded-lg border border-line text-sm text-muted transition hover:border-danger hover:text-danger">✕</button>
                </div>

                {{-- body --}}
                <div class="p-5">
                    {{-- preview gambar --}}
                    <div class="grid aspect-[3/4] place-items-center overflow-hidden rounded-xl border border-line bg-gradient-to-br from-[#EEF2FF] to-[#D4E4FF] text-7xl">
                        🧾
                    </div>

                    {{-- info ringkas --}}
                    <div class="mt-4 space-y-2 rounded-xl border border-line bg-cream/50 p-3 text-[12.5px]">
                        <div class="flex items-center justify-between">
                            <span class="text-muted">Penjual</span>
                            <span class="font-semibold" id="proofSeller">Siti Wulandari</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-muted">Paket</span>
                            <span class="font-semibold" id="proofPlan">Paket 3 Bulan</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-muted">Nominal</span>
                            <span class="font-bold text-brand-500" id="proofAmount">Rp 40.000</span>
                        </div>
                    </div>

                    {{-- catatan reject --}}
                    <div class="mt-3">
                        <label class="mb-1 block text-[12px] font-semibold">Catatan (opsional)</label>
                        <textarea rows="2" placeholder="Alasan penolakan atau catatan verifikasi…"
                            class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"></textarea>
                    </div>
                </div>

                {{-- footer --}}
                <div class="flex items-center gap-2 border-t border-line bg-cream/30 px-5 py-3.5">
                    <button onclick="closeProof()" class="rounded-lg border border-line px-3.5 py-2 text-[12.5px] font-semibold text-muted transition hover:border-brand-500 hover:text-brand-500">
                        Tutup
                    </button>
                    <div class="ml-auto flex items-center gap-2">
                        <button onclick="closeProof()" class="rounded-lg bg-danger px-3.5 py-2 text-[12.5px] font-semibold text-white transition hover:bg-danger/90">
                            ✕ Tolak
                        </button>
                        <button onclick="closeProof()" class="rounded-lg bg-mint px-3.5 py-2 text-[12.5px] font-semibold text-white transition hover:bg-mint/90">
                            ✓ Verifikasi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
