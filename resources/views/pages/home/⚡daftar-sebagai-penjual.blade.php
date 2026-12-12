<?php

use App\Models\stores;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Flux\Flux;


new class extends Component
{
    use WithFileUploads;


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
public function mount()
{
    if (session()->has('success')) {
        Flux::toast(
            heading: 'Pendaftaran Berhasil!',
            text: session('success'),
            variant: 'success'
        );
    }
}

    public function simpan()
    {

        $validate = $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|min:6|max:255|unique:stores,slug',
            'description' => 'required|string',
            'logo' => 'nullable|image|max:2048',
            'banner' => 'nullable|image|max:5120',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'required|string|max:20',
            'address' => 'required|string',
            'district' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
        ]);

        if ($this->logo) {
            $validate['logo'] = $this->logo->store('stores/logos', 'public');
        }

        if ($this->banner) {
            $validate['banner'] = $this->banner->store('stores/banners', 'public');
        }
        $validate['user_id'] = auth()->id();

        Stores::create($validate);

return redirect()
    ->route('daftar-sebagai-penjual')
    ->with('success', 'Pendaftaran toko berhasil dikirim!');
    }

    public function render()
    {
        return $this->view()->layout('layouts.home');
    }
};
?>

<div>
    {{-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius --}}


    {{-- ===================== NAVBAR ===================== --}}
@include('header')

    {{-- ===================== HERO PEMBUKA ===================== --}}
    <section class="relative overflow-hidden border-b border-line bg-gradient-to-b from-cream to-brand-50/40">
        <div class="pointer-events-none absolute -top-20 -right-20 size-72 rounded-full bg-[radial-gradient(circle,rgba(255,107,53,.15),transparent_70%)]"></div>

        <div class="relative mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14">
            {{-- badge --}}
            <span class="mb-3 inline-flex items-center gap-2 rounded-full bg-brand-50 px-3.5 py-1.5 text-[12px] font-semibold text-brand-600">
                <span class="size-2 rounded-full bg-brand-500"></span>
                Gratis daftar · Aktif setelah verifikasi
            </span>

            <h1 class="max-w-2xl text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl md:text-4xl">
                Buka Toko Kamu di <span class="bg-gradient-to-br from-brand-500 to-brand-400 bg-clip-text text-transparent">Pasarku</span>
            </h1>
            <p class="mt-3 max-w-xl text-[14.5px] leading-relaxed text-muted sm:text-[15.5px]">
                Isi data toko dengan lengkap. Verifikasi 1×24 jam kerja. Setelah aktif, kamu bisa langsung jualan barang baru, bekas, lama, atau yang masih layak pakai.
            </p>

            {{-- steps --}}
            <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-2 text-[12.5px]">
                <div class="flex items-center gap-2">
                    <span class="grid size-6 place-items-center rounded-full bg-brand-500 text-[10px] font-bold text-white">1</span>
                    <span class="font-semibold text-brand-600">Isi Data Toko</span>
                </div>
                <span class="hidden text-muted/40 sm:inline">→</span>
                <div class="flex items-center gap-2 opacity-60">
                    <span class="grid size-6 place-items-center rounded-full bg-line text-[10px] font-bold text-muted">2</span>
                    <span class="text-muted">Verifikasi Admin</span>
                </div>
                <span class="hidden text-muted/40 sm:inline">→</span>
                <div class="flex items-center gap-2 opacity-60">
                    <span class="grid size-6 place-items-center rounded-full bg-line text-[10px] font-bold text-muted">3</span>
                    <span class="text-muted">Mulai Jualan</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FORM + SIDEBAR ===================== --}}
    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        <div class="grid gap-6 lg:grid-cols-[1fr_320px] lg:gap-8">

            {{-- ============ FORM ============ --}}
            <form
            wire:submit="simpan"
                enctype="multipart/form-data"
                class="min-w-0 space-y-5"
                id="sellerForm"
            >
                {{-- ========== SECTION 1: INFO TOKO ========== --}}
                <section class="rounded-2xl border border-line bg-white">
                    <div class="border-b border-line p-5">
                        <div class="flex items-start gap-3">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-[12px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">1</span>
                            <div>
                                <h2 class="text-[15px] font-bold">Info Toko</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Nama dan deskripsi yang akan dilihat pembeli.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 p-5">

                        {{-- name --}}
                        <div>
                            <label for="name" class="mb-1.5 block text-[12.5px] font-semibold">
                                Nama Toko <span class="text-danger">*</span>
                            </label>
                            <input
                            wire:model="name"
                                id="name"
                                name="name"
                                type="text"
                                maxlength="255"
                                placeholder="Contoh: Rizky Gadget Store"
                                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13.5px] outline-none transition placeholder:text-muted/60 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                            >
                            <p class="mt-1 text-[11px] text-muted">Nama yang menarik bikin pembeli lebih percaya.</p>
                        </div>

                        {{-- slug --}}
                        <div>
                            <label for="slug" class="mb-1.5 block text-[12.5px] font-semibold">
                                URL Toko <span class="text-danger">*</span>
                            </label>
                            <div class="flex overflow-hidden rounded-lg border border-line bg-white transition focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-500/15">
                                <span class="flex shrink-0 items-center border-r border-line bg-cream px-3 text-[12px] font-medium text-muted">
                                    pasarku.id/toko/
                                </span>
                                <input
                                wire:model="slug"
                                    id="slug"
                                    name="slug"
                                    type="text"
                                    maxlength="255"
                                    pattern="[a-z0-9\-]+"
                                    placeholder="rizky-gadget-store"
                                    class="w-full bg-transparent px-3 py-2.5 text-[13.5px] outline-none placeholder:text-muted/60"
                                >
                            </div>
                            <p class="mt-1 text-[11px] text-muted">Otomatis dari nama toko. Hanya huruf kecil, angka, dan tanda minus.</p>
                        </div>

                        {{-- description --}}
                        <div>
                            <label for="description" class="mb-1.5 block text-[12.5px] font-semibold">
                                Deskripsi Toko
                                <span class="text-[11px] font-normal text-muted">(opsional)</span>
                            </label>
                            <textarea
                            wire:model="description"
                                id="description"
                                name="description"
                                rows="3"
                                maxlength="2000"
                                placeholder="Ceritakan singkat toko kamu, produk yang dijual, atau keunggulan yang bikin pembeli tertarik…"
                                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13.5px] leading-relaxed outline-none transition placeholder:text-muted/60 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                            ></textarea>
                            <div class="mt-1 flex items-center justify-between text-[11px] text-muted">
                                <span>Bisa diubah kapan saja dari dashboard.</span>
                                <span id="descCount">0/2000</span>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- ========== SECTION 2: KONTAK ========== --}}
                <section class="rounded-2xl border border-line bg-white">
                    <div class="border-b border-line p-5">
                        <div class="flex items-start gap-3">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-[12px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">2</span>
                            <div>
                                <h2 class="text-[15px] font-bold">Kontak</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Nomor yang bisa dihubungi pembeli untuk transaksi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 p-5">
                        <div class="grid gap-4 sm:grid-cols-2">

                            {{-- phone --}}
                            <div>
                                <label for="phone" class="mb-1.5 block text-[12.5px] font-semibold">
                                    No. Telepon
                                    <span class="text-[11px] font-normal text-muted">(opsional)</span>
                                </label>
                                <input
                                wire:model="phone"
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    maxlength="20"
                                    placeholder="021-12345678"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13.5px] outline-none transition placeholder:text-muted/60 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                                >
                            </div>

                            {{-- whatsapp --}}
                            <div>
                                <label for="whatsapp" class="mb-1.5 block text-[12.5px] font-semibold">
                                    No. WhatsApp <span class="text-danger">*</span>
                                </label>
                                <div class="flex overflow-hidden rounded-lg border border-line bg-white transition focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-500/15">
                                    <span class="flex shrink-0 items-center gap-1 border-r border-line bg-cream px-2.5 text-[12px] font-medium text-muted">
                                        <span class="text-base">🇮🇩</span> +62
                                    </span>
                                    <input
                                    wire:model="whatsapp"
                                        id="whatsapp"
                                        name="whatsapp"
                                        type="tel"
                                        maxlength="20"
                                        placeholder="81234567890"
                                        class="w-full bg-transparent px-3 py-2.5 text-[13.5px] outline-none placeholder:text-muted/60"
                                    >
                                </div>
                                <p class="mt-1 text-[11px] text-muted">Tanpa angka 0 di depan. Contoh: 81234567890</p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- ========== SECTION 3: ALAMAT ========== --}}
                <section class="rounded-2xl border border-line bg-white">
                    <div class="border-b border-line p-5">
                        <div class="flex items-start gap-3">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-[12px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">3</span>
                            <div>
                                <h2 class="text-[15px] font-bold">Alamat Toko</h2>
                                <p class="mt-0.5 text-[12px] text-muted">Alamat fisik toko untuk COD atau kirim barang.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 p-5">

                        {{-- address --}}
                        <div>
                            <label for="address" class="mb-1.5 block text-[12.5px] font-semibold">
                                Alamat Lengkap <span class="text-danger">*</span>
                            </label>
                            <textarea
                            wire:model="address"
                                id="address"
                                name="address"
                                rows="2"
                                placeholder="Nama jalan, nomor rumah, RT/RW, patokan…"
                                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13.5px] leading-relaxed outline-none transition placeholder:text-muted/60 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                            ></textarea>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            {{-- district --}}
                            <div>
                                <label for="district" class="mb-1.5 block text-[12.5px] font-semibold">
                                    Kecamatan <span class="text-danger">*</span>
                                </label>
                                <input
                                wire:model="district"
                                    id="district"
                                    name="district"
                                    type="text"
                                    maxlength="255"
                                    placeholder="Contoh: Kebayoran Baru"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13.5px] outline-none transition placeholder:text-muted/60 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                                >
                            </div>

                            {{-- city --}}
                            <div>
                                <label for="city" class="mb-1.5 block text-[12.5px] font-semibold">
                                    Kota / Kabupaten <span class="text-danger">*</span>
                                </label>
                                <input
                                wire:model="city"
                                    type="text"
                                    maxlength="255"
                                    placeholder="Contoh: Jakarta Selatan"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13.5px] outline-none transition placeholder:text-muted/60 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                                >
                            </div>
                        </div>

                        {{-- province --}}
                        <div>
                            <label for="province" class="mb-1.5 block text-[12.5px] font-semibold">
                                Provinsi <span class="text-danger">*</span>
                            </label>
                            <select
                            wire:model="province"
                                id="province"
                                name="province"
                                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-[13.5px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                            >
                                <option value="">— Pilih Provinsi —</option>
                                @foreach (['DKI Jakarta','Jawa Barat','Jawa Tengah','Jawa Timur','Banten','DI Yogyakarta','Bali','Sumatera Utara','Sumatera Barat','Sumatera Selatan','Riau','Kalimantan Timur','Kalimantan Barat','Kalimantan Selatan','Sulawesi Selatan','Sulawesi Utara','Papua','Lainnya'] as $prov)
                                    <option value="{{ $prov }}">{{ $prov }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </section>

                {{-- ========== SECTION 4: LOGO & BANNER ========== --}}

<section class="rounded-2xl border border-line bg-white">
    <div class="border-b border-line p-5">
        <div class="flex items-start gap-3">
            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-[12px] font-bold text-white shadow-[0_4px_12px_rgba(255,107,53,.3)]">
                4
            </span>
            <div>
                <h2 class="text-[15px] font-bold">Logo & Banner</h2>
                <p class="mt-0.5 text-[12px] text-muted">
                    Opsional — bisa diubah nanti dari dashboard.
                </p>
            </div>
        </div>
    </div>

    <div class="space-y-5 p-5">

        {{-- LOGO --}}
        <div>
            <label class="mb-2 block text-[12.5px] font-semibold">
                Logo Toko
                <span class="text-[11px] font-normal text-muted">
                    (JPG/PNG, max 2MB)
                </span>
            </label>

            <div class="flex items-center gap-4">

                {{-- Preview Logo --}}
                <div class="relative grid size-20 shrink-0 place-items-center overflow-hidden rounded-xl border-2 border-dashed border-line bg-cream">

                    @if ($logo)
                        <img
                            src="{{ $logo->temporaryUrl() }}"
                            class="size-full object-cover"
                            alt="Preview Logo"
                        >
                    @else
                        <span class="text-2xl text-muted">🖼️</span>
                    @endif

                    {{-- Loading --}}
                    <div
                        wire:loading.flex
                        wire:target="logo"
                        class="absolute inset-0 items-center justify-center bg-black/50"
                    >
                        <svg class="size-7 animate-spin text-white"
                             viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"
                                opacity=".25"/>
                            <path d="M4 12a8 8 0 0 1 8-8"
                                stroke="currentColor" stroke-width="4"
                                stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>

                <div class="min-w-0 flex-1">
                    <label
                        for="logo"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-line bg-white px-3 py-2 text-[12px] font-semibold transition hover:border-brand-500 hover:text-brand-500"
                    >
                        📁 Pilih Logo
                    </label>

                    <input
                        wire:model="logo"
                        id="logo"
                        type="file"
                        accept="image/png,image/jpeg,image/jpg"
                        class="hidden"
                    >

                    @if ($logo)
                        <p class="mt-1.5 truncate text-[11px] text-brand-500">
                            {{ $logo->getClientOriginalName() }}
                        </p>
                    @else
                        <p class="mt-1.5 text-[11px] text-muted">
                            Rasio 1:1 direkomendasikan (512×512px).
                        </p>
                    @endif

                    <div wire:loading wire:target="logo"
                         class="mt-1 text-[11px] text-brand-500">
                        Mengunggah logo...
                    </div>

                    @error('logo')
                        <p class="mt-1 text-[11px] text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- BANNER --}}
        <div class="border-t border-line pt-4">
            <label class="mb-2 block text-[12.5px] font-semibold">
                Banner Toko
                <span class="text-[11px] font-normal text-muted">
                    (JPG/PNG, max 4MB)
                </span>
            </label>

            {{-- Preview Banner --}}
            <div class="relative grid h-28 w-full place-items-center overflow-hidden rounded-xl border-2 border-dashed border-line bg-cream sm:h-36">

                @if ($banner)
                    <img
                        src="{{ $banner->temporaryUrl() }}"
                        class="size-full object-cover"
                        alt="Preview Banner"
                    >
                @else
                    <span class="text-3xl text-muted">🌄</span>
                @endif

                {{-- Loading --}}
                <div
                    wire:loading.flex
                    wire:target="banner"
                    class="absolute inset-0 items-center justify-center bg-black/50"
                >
                    <div class="flex items-center gap-2 text-sm font-medium text-white">
                        <svg class="size-6 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"
                                opacity=".25"/>
                            <path d="M4 12a8 8 0 0 1 8-8"
                                stroke="currentColor" stroke-width="4"
                                stroke-linecap="round"/>
                        </svg>
                        Mengunggah banner...
                    </div>
                </div>
            </div>

            <div class="mt-2 flex flex-wrap items-center gap-3">
                <label
                    for="banner"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-line bg-white px-3 py-2 text-[12px] font-semibold transition hover:border-brand-500 hover:text-brand-500"
                >
                    📁 Pilih Banner
                </label>

                <input
                    wire:model="banner"
                    id="banner"
                    type="file"
                    accept="image/png,image/jpeg,image/jpg"
                    class="hidden"
                >

                <p class="text-[11px] text-muted">
                    Rasio 4:1 (1200×300px).
                </p>
            </div>

            @if ($banner)
                <p class="mt-1.5 truncate text-[11px] text-brand-500">
                    {{ $banner->getClientOriginalName() }}
                </p>
            @endif

            @error('banner')
                <p class="mt-1 text-[11px] text-red-500">
                    {{ $message }}
                </p>
            @enderror
        </div>

    </div>
</section>


                {{-- ========== SUBMIT ========== --}}
                <section class="rounded-2xl border border-line bg-white p-5">
                    <label class="flex cursor-pointer items-start gap-3 text-[12.5px] leading-relaxed">
                        <input type="checkbox" name="terms" required class="mt-0.5 size-4 shrink-0 rounded border-line accent-brand-500 focus:ring-brand-500/30">
                        <span class="text-ink-800/90">
                            Saya menyatakan data toko yang saya isi adalah benar, dan saya setuju dengan
                            <a href="#" class="font-semibold text-brand-500 hover:text-brand-600">Syarat & Ketentuan</a> serta
                            <a href="#" class="font-semibold text-brand-500 hover:text-brand-600">Kebijakan Penjual</a> Pasarku.
                        </span>
                    </label>

<button
    type="submit"
    wire:loading.attr="disabled"
    wire:loading.class="opacity-60 cursor-not-allowed"
    class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-6 py-3.5 text-[14px] font-semibold text-white shadow-[0_8px_22px_rgba(255,107,53,.35)] transition hover:-translate-y-0.5 hover:bg-brand-600 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-60"
>
    <span wire:loading.remove>
        Kirim Pendaftaran Toko →
    </span>

    <span wire:loading class="flex items-center gap-2">
        <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity=".25"/>
            <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
        </svg>
        Mengirim pendaftaran...
    </span>
</button>
                    <p class="mt-3 flex items-center justify-center gap-1.5 text-[11.5px] text-muted">
                        <span>🔒</span>
                        Data kamu aman · Verifikasi 1×24 jam kerja
                    </p>
                </section>
            </form>

            {{-- ============ SIDEBAR ============ --}}
            <aside class="space-y-4 lg:sticky lg:top-20 lg:self-start">

                {{-- biaya --}}
                <div class="rounded-2xl border border-line bg-gradient-to-br from-ink-900 to-ink-800 p-5 text-white">
                    <div class="mb-3 flex items-center gap-2 text-[11px] font-semibold text-brand-400">
                        <span>💰</span> BIAYA SEWA
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span class="text-sm font-bold">Rp</span>
                        <span class="text-3xl font-extrabold">15.000</span>
                        <span class="text-sm text-[#A0A0B8]">/bulan</span>
                    </div>
                    <p class="mt-2 text-[12px] leading-relaxed text-[#A0A0B8]">
                        Cuma Rp15rb/bulan, tanpa komisi per transaksi. Bisa berhenti kapan saja.
                    </p>
                </div>

                {{-- preview toko --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="mb-3 text-[10.5px] font-bold uppercase tracking-wider text-muted">Preview Toko</div>

                    {{-- banner mini --}}
                    <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-brand-400 to-brand-500">
                        <div id="previewBanner" class="grid h-16 place-items-center text-2xl opacity-50">🌄</div>
                    </div>

                    {{-- logo + nama --}}
                    <div class="relative -mt-6 flex items-end gap-2 px-2">
                        <div id="previewLogo" class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-xl border-2 border-white bg-cream text-xl shadow-sm">🛒</div>
                        <div class="mb-1 min-w-0 flex-1">
                            <div id="previewName" class="truncate text-[13px] font-bold">Nama Toko</div>
                            <div id="previewSlug" class="truncate font-mono text-[10px] text-muted">pasarku.id/toko/...</div>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center gap-2 border-t border-line pt-3 text-[11px] text-muted">
                        <span class="inline-flex items-center gap-1 rounded-full bg-warn/10 px-2 py-0.5 font-bold text-warn">⏳ Pending</span>
                        <span>Tampil setelah diverifikasi</span>
                    </div>
                </div>

                {{-- benefit --}}
                <div class="rounded-2xl border border-line bg-white p-4">
                    <h3 class="mb-3 text-[13px] font-bold">Yang Kamu Dapat</h3>
                    <ul class="space-y-2 text-[12px]">
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 grid size-4 shrink-0 place-items-center rounded-full bg-mint/15 text-[9px] font-bold text-mint">✓</span>
                            <span>Upload produk tanpa batas</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 grid size-4 shrink-0 place-items-center rounded-full bg-mint/15 text-[9px] font-bold text-mint">✓</span>
                            <span>Jual semua kondisi barang</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 grid size-4 shrink-0 place-items-center rounded-full bg-mint/15 text-[9px] font-bold text-mint">✓</span>
                            <span>Chat langsung dengan pembeli</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 grid size-4 shrink-0 place-items-center rounded-full bg-mint/15 text-[9px] font-bold text-mint">✓</span>
                            <span>Dashboard & statistik penjualan</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 grid size-4 shrink-0 place-items-center rounded-full bg-mint/15 text-[9px] font-bold text-mint">✓</span>
                            <span>Tanpa komisi per transaksi</span>
                        </li>
                    </ul>
                </div>

                {{-- bantuan --}}
                <div class="rounded-2xl border border-line bg-cream p-4 text-[11.5px] text-muted">
                    <div class="mb-1 flex items-center gap-1.5 text-[12px] font-semibold text-ink-900">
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
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 text-[12px] text-muted sm:px-6">
            <span>© 2026 Pasarku. All rights reserved.</span>
            <div class="flex gap-5">
                <a href="#" class="transition hover:text-brand-500">Syarat</a>
                <a href="#" class="transition hover:text-brand-500">Privasi</a>
                <a href="#" class="transition hover:text-brand-500">Bantuan</a>
            </div>
        </div>
    </footer>


</div>
