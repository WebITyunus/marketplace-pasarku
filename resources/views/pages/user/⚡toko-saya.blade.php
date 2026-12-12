<?php

use App\Models\Stores;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

new class extends Component
{
    public $name = '';
    public $slug = '';
    public $description = '';
    public $logo;
    public $banner;
    public $phone = '';
    public $whatsapp = '';
    public $address = '';
    public $district = '';
    public $city = '';
    public $province = '';
    public $idtoko;

    public function mount()
{
    $data = Auth::user()->usertoko;

    if (!$data) {
        abort(404);
    }

    $this->name = $data->name;
    $this->slug = $data->slug;
    $this->description = $data->description;
    $this->phone = $data->phone;
    $this->whatsapp = $data->whatsapp;
    $this->address = $data->address;
    $this->district = $data->district;
    $this->city = $data->city;
    $this->province = $data->province;
}

public function simpan()
{
    $this->validate([
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255',
        'description' => 'nullable|string',
        'phone' => 'nullable|string|max:20',
        'whatsapp' => 'required|string|max:20',
        'address' => 'required|string',
        'district' => 'required|string|max:100',
        'city' => 'required|string|max:100',
        'province' => 'required|string|max:100',
    ]);

    $data = Auth::user()->usertoko;

    $data->update([
        'name' => $this->name,
        'slug' => $this->slug,
        'description' => $this->description,
        'phone' => $this->phone,
        'whatsapp' => $this->whatsapp,
        'address' => $this->address,
        'district' => $this->district,
        'city' => $this->city,
        'province' => $this->province,
    ]);

    session()->flash('success', 'Informasi toko berhasil diperbarui!');
}

    public function render()
    {
        $data = Auth::user()->usertoko;
        return $this->view([
            'data' => $data
        ])->layout('layouts.user');
    }
};
?>


<div>
    {{-- The biggest battle is the war against ignorance. - Mustafa Kemal Atatürk --}}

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
                    <span>Pengaturan</span>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Profil Toko</span>
                </div>

                <div class="ml-auto flex items-center gap-2">
                    <a href="/" target="_blank" class="hidden items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500 sm:inline-flex">
                        👁️ Lihat Toko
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
            {{-- flash --}}
            @if (session()->has('success'))
                <div class="mb-4 flex items-start gap-3 rounded-xl border border-mint/30 bg-mint/5 p-3.5 text-[13px]">
                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-mint text-[10px] font-bold text-white">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            {{-- heading --}}
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Profil Toko</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Kelola informasi toko yang tampil ke pembeli.</p>
                </div>
                <div class="flex items-center gap-2">
@if ($data->status === 'active')
    <span class="inline-flex items-center gap-1.5 rounded-full border border-mint/25 bg-mint/10 px-3 py-1.5 text-[11.5px] font-semibold text-mint shadow-2xs">
        <span class="size-1.5 rounded-full bg-mint ring-2 ring-mint/30"></span>
        Toko Aktif
    </span>
@elseif ($data->status === 'inactive')
    <span class="inline-flex items-center gap-1.5 rounded-full border border-warn/25 bg-warn/10 px-3 py-1.5 text-[11.5px] font-semibold text-warn shadow-2xs">
        <span class="size-1.5 rounded-full bg-warn ring-2 ring-warn/30"></span>
        Toko Tidak Aktif
    </span>
@else
    <span class="inline-flex items-center gap-1.5 rounded-full border border-danger/25 bg-danger/10 px-3 py-1.5 text-[11.5px] font-semibold text-danger shadow-2xs">
        <span class="size-1.5 rounded-full bg-danger ring-2 ring-danger/30"></span>
        Toko Suspend
    </span>
@endif

                    <a href="/" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-[12.5px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
                        👁️ Preview Toko
                    </a>
                </div>
            </div>

            {{-- ===================== PREVIEW TOKO CARD ===================== --}}
            <div class="mb-4 overflow-hidden rounded-2xl border border-line bg-white">

                {{-- banner --}}
                <div class="relative h-32 bg-gradient-to-br from-brand-500 via-brand-400 to-[#FFB085] sm:h-40">
                    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px; m-3"></div>

                    {{-- tombol edit banner --}}
                    <button class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-lg bg-white/90 px-3 py-1.5 text-[11px] font-semibold text-ink-900 shadow-sm backdrop-blur transition hover:bg-white">
                        ✏️ Ganti Banner
                    </button>
                </div>

                {{-- info toko --}}
                <div class="relative px-4 pb-4 sm:px-6 sm:pb-5">
                    <div class="-mt-10 flex flex-wrap items-end gap-3 sm:-mt-12">
                        {{-- logo --}}
                        <div class="relative">
                            <div class="grid size-20 shrink-0 place-items-center rounded-2xl border-4 border-white bg-gradient-to-br from-brand-500 to-brand-400 text-2xl font-extrabold text-white shadow-lg sm:size-24">
                                RG
                            </div>
                            <button class="absolute -bottom-1 -right-1 grid size-7 place-items-center rounded-full border-2 border-white bg-white text-[11px] text-brand-500 shadow-sm transition hover:bg-brand-50" title="Ganti Logo">
                                ✏️
                            </button>
                        </div>

                        {{-- nama + badges --}}
                        <div class="min-w-0 flex-1 pb-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-extrabold tracking-tight sm:text-xl">{{ $data->name }}</h2>
@if ($data->verification_status === 'verified')
    <span class="inline-flex items-center gap-1 rounded-full border border-mint/25 bg-mint/10 px-2 py-0.5 text-[10px] font-bold text-mint shadow-2xs">
        <span class="grid size-3 place-items-center rounded-full bg-mint text-[7px] text-white">✓</span>
        Terverifikasi
    </span>
@elseif ($data->verification_status === 'pending')
    <span class="inline-flex items-center gap-1 rounded-full border border-warn/25 bg-warn/10 px-2 py-0.5 text-[10px] font-bold text-warn shadow-2xs">
        <span class="grid size-3 place-items-center rounded-full bg-warn text-[7px] text-white">!</span>
        Pending
    </span>
@else
    <span class="inline-flex items-center gap-1 rounded-full border border-danger/25 bg-danger/10 px-2 py-0.5 text-[10px] font-bold text-danger shadow-2xs">
        <span class="grid size-3 place-items-center rounded-full bg-danger text-[7px] text-white">✕</span>
        Reject
    </span>
@endif

                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                <a href="#" class="inline-flex items-center gap-1 font-mono transition hover:text-brand-500">
                                    pasarku.id/toko/{{ $data->slug }}
                                </a>
                                <span class="text-muted/40">•</span>
                                <span class="inline-flex items-center gap-1">📍 {{ $data->district }} ,{{ $data->city }} ,{{ $data->province }}</span>
                                <span class="text-muted/40">•</span>
                                <span class="inline-flex items-center gap-1">📅{{ $data->created_at }}</span>
                            </div>
                        </div>

                        {{-- rating --}}
                        <div class="ml-auto hidden pb-1 text-right sm:block">
                            <div class="flex items-center justify-end gap-1">
                                <span class="text-[#FFB800]">★★★★★</span>
                                <span class="text-base font-extrabold">4.9</span>
                            </div>
                            <div class="text-[10.5px] text-muted">127 ulasan</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== MAIN GRID ===================== --}}
            <div class="grid gap-4 lg:grid-cols-[1fr_360px] xl:gap-6">

                {{-- ==================== LEFT: FORM EDIT ==================== --}}
                <div class="min-w-0 space-y-4">

<form wire:submit="simpan" class="rounded-2xl border border-line bg-white">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-4 py-3.5 sm:px-5">
        <div class="flex items-center gap-2">
            <span class="grid size-7 place-items-center rounded-lg bg-brand-50 text-sm text-brand-500">🏪</span>
            <h2 class="text-[14px] font-bold">Informasi Toko</h2>
        </div>

        <button type="submit"
            wire:loading.attr="disabled"
            class="rounded-lg bg-brand-500 px-3 py-1.5 text-[11.5px] font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50">
            <span wire:loading.remove wire:target="simpan">💾 Simpan Perubahan</span>
            <span wire:loading wire:target="simpan">Menyimpan...</span>
        </button>
    </div>

    <div class="space-y-6 p-4 sm:p-5">

        {{-- INFORMASI DASAR --}}
        <div class="space-y-4">
            <h3 class="text-[12px] font-bold text-brand-500">Informasi Dasar</h3>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-[12px] font-semibold">
                        Nama Toko <span class="text-danger">*</span>
                    </label>
                    <input type="text" wire:model="name"
                        class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">

                    @error('name')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-[12px] font-semibold">
                        URL Toko <span class="text-danger">*</span>
                    </label>
                    <div class="flex overflow-hidden rounded-lg border border-line bg-white transition focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-500/10">
                        <span class="flex shrink-0 items-center border-r border-line bg-cream px-2.5 text-[11.5px] font-medium text-muted">
                            pasarku.id/toko/
                        </span>
                        <input type="text" wire:model="slug"
                            class="w-full bg-transparent px-3 py-2.5 text-[13px] font-mono outline-none">
                    </div>

                    @error('slug')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-[12px] font-semibold">Deskripsi Toko</label>
                <textarea rows="3" wire:model="description"
                    class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] leading-relaxed outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"></textarea>

                @error('description')
                    <span class="text-xs text-danger">{{ $message }}</span>
                @enderror

                <p class="mt-1 text-[11px] text-muted">
                    Buat pembeli lebih percaya dengan deskripsi lengkap.
                </p>
            </div>
        </div>

        <div class="border-t border-line"></div>

        {{-- KONTAK --}}
        <div class="space-y-4">
            <h3 class="text-[12px] font-bold text-brand-500">Kontak & Alamat</h3>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-[12px] font-semibold">
                        No. Telepon <span class="text-[11px] font-normal text-muted">(opsional)</span>
                    </label>
                    <input type="tel" wire:model="phone"
                        class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                </div>

                <div>
                    <label class="mb-1.5 block text-[12px] font-semibold">
                        WhatsApp <span class="text-danger">*</span>
                    </label>
                    <div class="flex overflow-hidden rounded-lg border border-line bg-white transition focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-500/10">
                        <span class="flex shrink-0 items-center gap-1 border-r border-line bg-cream px-2.5 text-[11.5px] font-medium text-muted">
                            🇮🇩 +62
                        </span>
                        <input type="tel" wire:model="whatsapp"
                            class="w-full bg-transparent px-3 py-2.5 text-[13px] outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-[12px] font-semibold">
                    Alamat Lengkap <span class="text-danger">*</span>
                </label>
                <textarea rows="2" wire:model="address"
                    class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] leading-relaxed outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"></textarea>
            </div>

            {{-- WILAYAH --}}
            <div class="grid gap-3 sm:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-[12px] font-semibold">Kecamatan</label>
                    <input type="text" wire:model="district"
                        class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                </div>

                <div>
                    <label class="mb-1.5 block text-[12px] font-semibold">Kota</label>
                    <input type="text" wire:model="city"
                        class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label class="mb-1.5 block text-[12px] font-semibold">Provinsi</label>
                    <input type="text" wire:model="province"
                        class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                </div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="flex justify-end border-t border-line pt-4">
            <button type="submit"
                wire:loading.attr="disabled"
                class="rounded-lg bg-brand-500 px-5 py-2.5 text-[12.5px] font-semibold text-white shadow-[0_4px_14px_rgba(255,107,53,.3)] transition hover:bg-brand-600 disabled:opacity-50">
                <span wire:loading.remove wire:target="simpan">💾 Simpan Perubahan</span>
                <span wire:loading wire:target="simpan">Menyimpan...</span>
            </button>
        </div>

    </div>
</form>


                    {{-- ========== CARD: PREFERENSI TOKO ========== --}}
                    <section class="rounded-2xl border border-line bg-white">
                        <div class="border-b border-line px-4 py-3.5 sm:px-5">
                            <div class="flex items-center gap-2">
                                <span class="grid size-7 place-items-center rounded-lg bg-brand-50 text-sm text-brand-500">⚙️</span>
                                <h2 class="text-[14px] font-bold">Preferensi Toko</h2>
                            </div>
                        </div>
                        <div class="p-4 sm:p-5">
                            <div class="space-y-3">

                                {{-- toko buka --}}
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line p-3.5 transition hover:bg-cream/30">
                                    <span class="switch mt-0.5">
                                        <input type="checkbox" checked>
                                        <span class="switch-track"></span>
                                        <span class="switch-thumb"></span>
                                    </span>
                                    <div class="flex-1">
                                        <div class="text-[13px] font-semibold">Toko Buka</div>
                                        <p class="mt-0.5 text-[11.5px] text-muted">Pembeli bisa melihat dan membeli produk kamu.</p>
                                    </div>
                                </label>

                                {{-- tampilkan kontak --}}
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line p-3.5 transition hover:bg-cream/30">
                                    <span class="switch mt-0.5">
                                        <input type="checkbox" checked>
                                        <span class="switch-track"></span>
                                        <span class="switch-thumb"></span>
                                    </span>
                                    <div class="flex-1">
                                        <div class="text-[13px] font-semibold">Tampilkan Kontak di Halaman Toko</div>
                                        <p class="mt-0.5 text-[11.5px] text-muted">Nomor WA & telepon bisa dilihat pembeli untuk COD.</p>
                                    </div>
                                </label>

                                {{-- terima COD --}}
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line p-3.5 transition hover:bg-cream/30">
                                    <span class="switch mt-0.5">
                                        <input type="checkbox" checked>
                                        <span class="switch-track"></span>
                                        <span class="switch-thumb"></span>
                                    </span>
                                    <div class="flex-1">
                                        <div class="text-[13px] font-semibold">Terima COD</div>
                                        <p class="mt-0.5 text-[11.5px] text-muted">Pembeli bisa bayar langsung saat barang diterima.</p>
                                    </div>
                                </label>

                                {{-- notif WA --}}
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line p-3.5 transition hover:bg-cream/30">
                                    <span class="switch mt-0.5">
                                        <input type="checkbox">
                                        <span class="switch-track"></span>
                                        <span class="switch-thumb"></span>
                                    </span>
                                    <div class="flex-1">
                                        <div class="text-[13px] font-semibold">Notifikasi WhatsApp</div>
                                        <p class="mt-0.5 text-[11.5px] text-muted">Terima notif pesanan baru via WA.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </section>

                </div>

                {{-- ==================== RIGHT: SIDEBAR INFO ==================== --}}
                <aside class="space-y-4 lg:sticky lg:top-20 lg:self-start">

                    {{-- stats toko --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <div class="mb-3 text-[11px] font-bold uppercase tracking-wider text-muted">Statistik Toko</div>

                        <div class="grid grid-cols-2 gap-2">
                            <div class="rounded-lg border border-line bg-cream/40 p-2.5 text-center">
                                <div class="text-lg font-extrabold text-brand-500">48</div>
                                <div class="text-[10.5px] text-muted">Produk</div>
                            </div>
                            <div class="rounded-lg border border-line bg-cream/40 p-2.5 text-center">
                                <div class="text-lg font-extrabold text-mint">342</div>
                                <div class="text-[10.5px] text-muted">Terjual</div>
                            </div>
                            <div class="rounded-lg border border-line bg-cream/40 p-2.5 text-center">
                                <div class="text-lg font-extrabold text-info">4.9</div>
                                <div class="text-[10.5px] text-muted">Rating</div>
                            </div>
                            <div class="rounded-lg border border-line bg-cream/40 p-2.5 text-center">
                                <div class="text-lg font-extrabold text-warn">127</div>
                                <div class="text-[10.5px] text-muted">Ulasan</div>
                            </div>
                        </div>
                    </div>

                    {{-- status verifikasi --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-muted">Status Verifikasi</div>
                            <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[9.5px] font-bold text-mint">✓ VERIFIED</span>
                        </div>

                        <div class="space-y-2.5">
                            <div class="flex items-start gap-2">
                                <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-mint text-[10px] font-bold text-white">✓</span>
                                <div class="flex-1">
                                    <div class="text-[12px] font-semibold">Email terverifikasi</div>
                                    <div class="text-[10.5px] text-muted">rizky@email.com</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-mint text-[10px] font-bold text-white">✓</span>
                                <div class="flex-1">
                                    <div class="text-[12px] font-semibold">No. WhatsApp terverifikasi</div>
                                    <div class="text-[10.5px] text-muted">0812-3456-7890</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-mint text-[10px] font-bold text-white">✓</span>
                                <div class="flex-1">
                                    <div class="text-[12px] font-semibold">Alamat terverifikasi</div>
                                    <div class="text-[10.5px] text-muted">Jakarta Selatan</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-line text-[10px] font-bold text-muted">○</span>
                                <div class="flex-1">
                                    <div class="text-[12px] font-semibold text-muted">KTP belum diunggah</div>
                                    <div class="text-[10.5px] text-muted">Opsional, tapi naikkan trust +30%</div>
                                </div>
                            </div>
                        </div>

                        <button class="mt-3 w-full rounded-lg border border-brand-500 px-3 py-2 text-[11.5px] font-semibold text-brand-500 transition hover:bg-brand-50">
                            Lengkapi Verifikasi →
                        </button>
                    </div>

                    {{-- performa --}}
                    <div class="rounded-2xl border border-line bg-white p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-muted">Performa Toko</div>
                            <span class="rounded-full bg-mint/10 px-2 py-0.5 text-[9.5px] font-bold text-mint">SEHAT</span>
                        </div>

                        <div class="space-y-2.5">
                            <div>
                                <div class="mb-1 flex items-center justify-between text-[11.5px]">
                                    <span>Kecepatan respon</span>
                                    <span class="font-bold text-mint">98%</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                    <div class="h-full rounded-full bg-mint" style="width: 98%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="mb-1 flex items-center justify-between text-[11.5px]">
                                    <span>Pengiriman tepat waktu</span>
                                    <span class="font-bold text-mint">94%</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                    <div class="h-full rounded-full bg-mint" style="width: 94%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="mb-1 flex items-center justify-between text-[11.5px]">
                                    <span>Pembatalan pesanan</span>
                                    <span class="font-bold text-warn">2,1%</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-cream">
                                    <div class="h-full rounded-full bg-warn" style="width: 8%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- danger zone --}}
                    <div class="rounded-2xl border border-danger/30 bg-white p-4">
                        <div class="mb-2 text-[11px] font-bold uppercase tracking-wider text-danger">⚠️ Zona Berbahaya</div>
                        <p class="mb-2.5 text-[11px] leading-relaxed text-muted">Menutup toko akan menyembunyikan semua produk dari halaman jual-beli.</p>
                        <button class="w-full rounded-lg bg-danger/10 px-3 py-2 text-[11.5px] font-semibold text-danger transition hover:bg-danger hover:text-white">
                            🚫 Tutup Toko Sementara
                        </button>
                    </div>

                </aside>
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
