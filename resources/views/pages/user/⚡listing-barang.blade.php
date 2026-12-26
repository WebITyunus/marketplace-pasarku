
<?php

use App\Models\brands;
use App\Models\categories;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\sales;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Interfaces\ImageManagerInterface;
use Intervention\Image\Format;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;


new class extends Component
{
    use WithPagination,WithFileUploads;

    // untuk pencarian
        public $search = '';
        public $carikategori = '';
        public $carikondisi = '';
        public $caristatus = '';
    // untuk modal
    public $showModal = false;
    public $modalType = null;
    public $selectListing = null;

    // ================= FORM LISTING =================
    public $name = '';
    public $slug = '';
    public $description = '';
    public $category_id = '';
    public $brand_id = '';
    public $condition = 'new';
    public $price = '';
    public $stock = 0;
    public $is_negotiable = 0;
    public $status = 'active';
    public $images = [];
    public $existingImages = [];

// ================= FORM PENJUALAN =================

public $quantity = 1;
public $sold_at = '';
public $notes = '';
public $price_sales='';

    private function imageRules(): array
{
    return [
        'images' => 'nullable|array|max:5',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    ];
}

    // ================= OPEN MODAL =================


public function openmodal($type, $id = null)
{
    $this->resetValidation();

    $this->reset([
        'images',
        'existingImages',
    ]);

    $this->modalType = $type;

    if (in_array($type, ['edit', 'detail', 'hapus', 'jual'])) {

        $storeId = Auth::user()->usertoko->id;

        $query = Listing::query()
            ->where('id', $id)
            ->where('store_id', $storeId)
            ->where('user_id', Auth::id());

        // Ambil gambar hanya untuk edit dan detail
        if (in_array($type, ['edit', 'detail'])) {
            $query->with('images');
        }

        $this->selectListing = $query->firstOrFail();

        // FORM PENJUALAN
        if ($type === 'jual') {
            $this->quantity = 1;
            $this->sold_at = now()->format('Y-m-d\TH:i');
            $this->notes = '';
        }

        // FORM EDIT DAN DETAIL
        if (in_array($type, ['edit', 'detail'])) {

            $this->name = $this->selectListing->name;
            $this->slug = $this->selectListing->slug;
            $this->description = $this->selectListing->description;

            $this->category_id = $this->selectListing->category_id;
            $this->brand_id = $this->selectListing->brand_id;

            $this->condition = $this->selectListing->condition;
            $this->price = $this->selectListing->price;
            $this->stock = $this->selectListing->stock;

            $this->is_negotiable = (int) $this->selectListing->is_negotiable;
            $this->status = $this->selectListing->status;

            $this->existingImages = $this->selectListing->images
                ->map(fn ($image) => [
                    'id' => $image->id,
                    'url' => Storage::disk('public')->url($image->image_path),
                    'is_primary' => $image->is_primary,
                ])
                ->toArray();
        }

    } else {

        $this->selectListing = null;

        $this->reset([
            'name',
            'slug',
            'description',
            'category_id',
            'brand_id',
            'price',
        ]);

        $this->condition = 'new';
        $this->stock = 0;
        $this->is_negotiable = 0;
        $this->status = 'active';
    }

    $this->showModal = true;
}


public function catatPenjualan()
{
    $this->validate([
        'quantity' => 'required|integer|min:1',
        'sold_at' => 'required|date',
        'notes' => 'nullable|string|max:1000',
    ]);

    try {

        DB::transaction(function () {

            $listing = Listing::query()
                ->where('id', $this->selectListing->id)
                ->where('store_id', Auth::user()->usertoko->id)
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa stok
            if ($this->quantity > $listing->stock) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi.',
                ]);
            }

            // Hitung total harga
            $this->price_sales = $listing->price * $this->quantity;

            // Simpan data penjualan
            sales::create([
                'store_id' => $listing->store_id,
                'listing_id' => $listing->id,
                'user_id' => Auth::id(),
                'quantity' => $this->quantity,
                'price' => $this->price_sales,
                'sold_at' => $this->sold_at,
                'notes' => $this->notes,
            ]);

            // Kurangi stok listing
            $listing->decrement('stock', $this->quantity);

        });

        session()->flash('success', 'Penjualan berhasil dicatat!');
        $this->closeModal();

    } catch (\Illuminate\Validation\ValidationException $e) {
        throw $e;

    } catch (\Throwable $th) {
        report($th);
        session()->flash('error', 'Gagal mencatat penjualan.');
    }
}

public function tambah()
{
    $this->brand_id = $this->brand_id === '' ? null : $this->brand_id;

    $validate = $this->validate(array_merge([
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:listings,slug',
        'description' => 'required|string',
        'category_id' => 'required|exists:categories,id',
        'brand_id' => 'nullable|exists:brands,id',
        'condition' => 'required|in:new,used',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'is_negotiable' => 'required|boolean',
        'status' => 'required|string|in:active,inactive',
    ], $this->imageRules()));

    try {
        $listing = Listing::create([
            'user_id' => auth()->id(),
            'store_id' => auth()->user()->usertoko?->id,
            'category_id' => $validate['category_id'],
            'brand_id' => $validate['brand_id'],
            'name' => $validate['name'],
            'slug' => $validate['slug'],
            'description' => $validate['description'],
            'condition' => $validate['condition'],
            'price' => $validate['price'],
            'stock' => $validate['stock'],
            'is_negotiable' => $validate['is_negotiable'],
            'status' => $validate['status'],
        ]);

        $this->simpanGambar($listing);

        session()->flash('success', 'Listing berhasil ditambahkan!');

        $this->closeModal();

    } catch (\Throwable $th) {
        report($th);

        session()->flash('error', 'Listing gagal ditambahkan.');
    }
}


private function simpanGambar($listing)
{
    $imageManager = app(ImageManagerInterface::class);

    $sudahAdaGambarUtama = $listing->images()
        ->where('is_primary', true)
        ->exists();

    $sortOrder = $listing->images()->count();

    foreach ($this->images ?? [] as $index => $image) {

        // Baca file upload Livewire
        $gambar = $imageManager->decode($image);

        // Konversi menjadi WebP kualitas 80
        $encodedImage = $gambar->encodeUsingFormat(
            Format::WEBP,
            quality: 80
        );

        $filename = Str::uuid() . '.webp';
        $path = 'listings/' . $filename;

        // Simpan file WebP
        Storage::disk('public')->put(
            $path,
            (string) $encodedImage
        );

        // Simpan data gambar
        ListingImage::create([
            'listing_id' => $listing->id,
            'image_path' => $path,
            'is_primary' => !$sudahAdaGambarUtama && $index === 0,
            'sort_order' => $sortOrder++,
        ]);

        if (!$sudahAdaGambarUtama) {
            $sudahAdaGambarUtama = true;
        }
    }
}

public function hapusFoto($imageId)
{
    // Pastikan listing yang sedang diedit milik seller login
    $listing = Listing::where('id', $this->selectListing->id)
        ->where('user_id', Auth::id())
        ->where('store_id', Auth::user()->usertoko->id)
        ->firstOrFail();

    // Pastikan foto memang milik listing tersebut
    $image = $listing->images()->findOrFail($imageId);

    $isPrimary = $image->is_primary;

    // Hapus data foto dari database
    $imagePath = $image->image_path;
    $image->delete();

    // Hapus file fisik dari storage
    Storage::disk('public')->delete($imagePath);

    // Jika foto utama dihapus, pilih foto pertama sebagai utama
    if ($isPrimary) {
        $fotoPertama = $listing->images()
            ->orderBy('sort_order')
            ->first();

        $fotoPertama?->update([
            'is_primary' => true,
        ]);
    }

    // Perbarui daftar foto yang ditampilkan
    $this->existingImages = $listing->images()
        ->orderBy('sort_order')
        ->get()
        ->map(fn ($image) => [
            'id' => $image->id,
            'url' => Storage::disk('public')->url($image->image_path),
            'is_primary' => $image->is_primary,
        ])
        ->toArray();

    session()->flash('success', 'Foto produk berhasil dihapus.');
}

public function hapus()
{
    // Pastikan barang yang dipilih milik user login
    $listing = Listing::query()
        ->where('id', $this->selectListing->id)
        ->where('user_id', Auth::id())
        ->where('store_id', Auth::user()->usertoko->id)
        ->with('images')
        ->firstOrFail();

    // Ambil seluruh path foto sebelum data dihapus
    $gambarPaths = $listing->images
        ->pluck('image_path')
        ->toArray();

    DB::transaction(function () use ($listing) {

        // Hapus seluruh data foto di database
        $listing->images()->delete();

        // Hapus data barang
        $listing->delete();
    });

    // Hapus seluruh file foto dari storage
    foreach ($gambarPaths as $path) {
        Storage::disk('public')->delete($path);
    }

    // Reset modal dan data terpilih
    $this->reset([
        'selectListing',
        'existingImages',
        'images',
        'showModal',
        'modalType',
    ]);

    session()->flash('success', 'Barang dan seluruh fotonya berhasil dihapus!');
}


public function update()
{
    $this->brand_id = $this->brand_id === '' ? null : $this->brand_id;

$jumlahGambarLama = $this->selectListing->images()->count();
$jumlahGambarBaru = count($this->images ?? []);

if ($jumlahGambarLama + $jumlahGambarBaru > 5) {
    $this->addError('images', 'Maksimal 5 gambar untuk setiap listing.');
    return;
}

$validate = $this->validate(array_merge([
    'name' => 'required|string|max:255',
    'slug' => [
        'required',
        'string',
        'max:255',
        Rule::unique('listings', 'slug')->ignore($this->selectListing->id),
    ],
    'description' => 'required|string',
    'category_id' => 'required|exists:categories,id',
    'brand_id' => 'nullable|exists:brands,id',
    'condition' => 'required|in:new,used',
    'price' => 'required|numeric|min:0',
    'stock' => 'required|integer|min:0',
    'is_negotiable' => 'required|boolean',
    'status' => 'required|string|in:active,inactive',
], $this->imageRules()));

    try {
        $this->selectListing->update($validate);
        $this->simpanGambar($this->selectListing);

        session()->flash('success', 'Listing berhasil diperbarui!');

        $this->closeModal();

    } catch (\Throwable $th) {
        report($th);

        session()->flash('error', 'Listing gagal diperbarui.');
    }
}

public function detail($id)
{
    $this->selectListing = Listing::with([
        'category',
        'brand',
        'store',
        'user',
    ])->findOrFail($id);

    $this->modalType = 'detail';
    $this->showModal = true;
}

    // ================= CLOSE MODAL =================

    public function closeModal()
    {
        $this->showModal = false;
        $this->modalType = null;
        $this->selectListing = null;

$this->reset([
    'name',
    'slug',
    'description',
    'category_id',
    'brand_id',
    'price',
    'images',
    'existingImages',

    // Reset form penjualan
    'quantity',
    'sold_at',
    'notes',
]);

        $this->condition = 'new';
        $this->stock = 0;
        $this->is_negotiable = 0;
        $this->status = 'active';

        $this->resetValidation();
    }

    // ================= RENDER & Reset Pencarian =================

   public function updatingSearch()
{
    $this->resetPage();
}


public function render()
{
    $user = Auth::user();
    $store = $user->usertoko;
    $kt = categories::where('store_id',Auth::user()->usertoko->id)->select(['id','name'])->get();


    $data = Listing::query()
        ->with(['category', 'brand', 'store', 'user'])
        ->where('user_id', $user->id)
        ->where('store_id', $store->id);

    if ($this->search) {
        $data->where('name', 'like', '%' . $this->search . '%');
    }

    if ($this->carikategori) {
        $data->where('category_id',$this->carikategori);
    }

    if ($this->carikondisi) {
        $data->where('condition',$this->carikondisi);
    }

        if ($this->caristatus) {
        $data->where('status',$this->caristatus);
    }

$storeId = Auth::user()->usertoko->id;
$total = Listing::where('store_id', $storeId)->count();
$produkactive = Listing::where('store_id', $storeId)
    ->where('status', 'active')
    ->count();
$produkinactive = Listing::where('store_id', $storeId)
    ->where('status', 'inactive')
    ->count();



    return $this->view([
        'produk' => $data->latest()->paginate(10),
        'kt'=>$kt,
        'kondisi' => Listing::CONDITIONS,
        'sts' => Listing::STATUSES,
        'total'=>$total,
        'produkactive'=>$produkactive,
        'produkinactive'=>$produkinactive,

        'kategori' => categories::with('parent')
            ->where('is_active', 1)
            ->where('store_id',$store->id)
            ->get(),

        'brands' => brands::where('store_id', Auth::user()->usertoko?->id)
    ->where('is_active', 1)
    ->get(),
    ])->layout('layouts.user');
}
};
?>


<div>




    {{-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca --}}

    @assets
<style>
    /* ---- Compact mode untuk layar pendek (landscape laptop / zoom 100%) ---- */
    @media (max-height: 680px) {
        #listing-modal-card { max-height: calc(100dvh - 0.5rem) !important; border-radius: 0.75rem !important; }
        #listing-modal-backdrop { padding: 0.25rem !important; }
        #listing-modal-header { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
        #listing-modal-footer { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
        #listing-modal-body   { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }

        #listing-modal-body form.space-y-4 > * + * { margin-top: 0.5rem !important; }
        #listing-modal-body label { margin-bottom: 0.25rem !important; }
        #listing-modal-body input,
        #listing-modal-body select,
        #listing-modal-body textarea {
            padding-top: 0.4rem !important;
            padding-bottom: 0.4rem !important;
            font-size: 12.5px !important;
        }
    }

    @media (max-height: 520px) {
        #listing-modal-header p { display: none !important; }
        #listing-modal-header,
        #listing-modal-footer { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
    }
</style>
@endassets


     {{-- ===================== OVERLAY (MOBILE) ===================== --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden" onclick="closeSidebar()"></div>

    {{-- ===================== SIDEBAR ===================== --}}
   @include('asidebar-seller')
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
            {{-- ===================== FLASH ALERT ===================== --}}
            @if (session()->has('success'))
                <div class="mb-4 flex items-start gap-3 rounded-xl border border-mint/30 bg-mint/5 p-3.5 text-[13px]">
                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-mint text-[10px] font-bold text-white">✓</span>
                    <span class="text-ink-800">{{ session('success') }}</span>
                </div>
            @endif
            @if (session()->has('error'))
                <div class="mb-4 flex items-start gap-3 rounded-xl border border-danger/30 bg-danger/5 p-3.5 text-[13px]">
                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-danger text-[10px] font-bold text-white">!</span>
                    <span class="text-ink-800">{{ session('error') }}</span>
                </div>
            @endif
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
                    <button wire:click="openmodal('tambah')" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-[13px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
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
                            <div class="mt-1 text-2xl font-extrabold tracking-tight">{{ $total }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">📦</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Aktif Dijual</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-mint">{{ $produkactive }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">✓</span>
                    </div>
                </div>


                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Ditolak / Nonaktif</div>
                            <div class="mt-1 text-2xl font-extrabold tracking-tight text-danger">{{ $produkinactive }}</div>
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
                            <input wire:model.live.debounce.500ms="search" type="text" name="q" placeholder="Cari nama produk, SKU, atau toko…"
                                class="w-full rounded-lg border border-line bg-white py-2 pl-9 pr-3 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                        </div>

                        {{-- kategori --}}
                        <select wire:model.live="carikategori" name="category" class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">
                            <option value="">Semua Kategori</option>
                            @foreach ($kt as $ktg )
                            <option value="{{ $ktg->id }}">{{ $ktg->name }}</option>
                            @endforeach
                        </select>

                        {{-- kondisi --}}
<select wire:model.live="carikondisi"
    name="condition"
    class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">

    <option value="">Semua Kondisi</option>

    @foreach ($kondisi as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>

                     {{-- status --}}
<select wire:model.live="caristatus"
    name="status"
    class="rounded-lg border border-line bg-white py-2 pl-3 pr-8 text-[13px] outline-none transition focus:border-brand-500">

    <option value="">Semua Status</option>

    @foreach ($sts as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>

                        {{-- <div class="flex gap-2">
                            <button type="submit" class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-brand-600 sm:flex-none">
                                Terapkan
                            </button>
                            <a href="#" class="grid place-items-center rounded-lg border border-line px-3 py-2 text-[13px] font-medium text-muted transition hover:border-brand-500 hover:text-brand-500">
                                Reset
                            </a>
                        </div> --}}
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

                       {{-- ROW: Listing --}}
@forelse ($produk as $p)
    <tr class="transition hover:bg-cream/30">
        {{-- Checkbox --}}
        <td class="px-3 py-3 sm:px-4">
            <input
                type="checkbox"
                value="{{ $p->id }}"
                class="rowCheck size-4 rounded border-line accent-brand-500"
            >
        </td>

        {{-- Nama produk --}}
        <td class="px-3 py-3 sm:px-4">
            <div class="flex items-center gap-2.5">
                {{-- <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-[#FFD9C2] to-[#FFB085] text-xl">
                    📱
                </div> --}}
                <div class="size-10 shrink-0 overflow-hidden rounded-lg bg-gray-100">
    @if ($p->primaryImage)
       <img
    src="{{ asset('storage/' . $p->primaryImage->image_path) }}"
    class="h-full w-full object-cover"
    alt="{{ $p->name }}"
    onerror="this.style.display='none'"
>
    @else
        <div class="grid h-full w-full place-items-center text-xl">
            📱
        </div>
    @endif
</div>

                <div class="min-w-0">
                    <div class="truncate font-semibold">
                        {{ $p->name }}
                    </div>
                    <div class="truncate text-[11px] text-muted">
                        {{ $p->slug }}
                    </div>
                </div>
            </div>
        </td>

        {{-- Toko --}}
        <td class="hidden px-3 py-3 md:table-cell">
            <span class="text-[12px] font-medium text-brand-500">
                {{ $p->store?->name ?? 'Personal' }}
            </span>
        </td>

        {{-- Kategori --}}
        <td class="hidden px-3 py-3 lg:table-cell">
            <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[10.5px] font-bold text-brand-600">
                {{ $p->category?->name ?? '-' }}
            </span>
        </td>

        {{-- Harga --}}
        <td class="px-3 py-3 text-[12.5px] font-bold text-brand-500">
            Rp {{ number_format($p->price, 0, ',', '.') }}
        </td>

        {{-- Kondisi --}}
        <td class="hidden px-3 py-3 sm:table-cell">
            @if ($p->condition === 'new')
                <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2 py-0.5 text-[10.5px] font-bold text-brand-600">
                    Baru
                </span>
            @else
                <span class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-2 py-0.5 text-[10.5px] font-bold text-orange-600">
                    Bekas
                </span>
            @endif
        </td>

        {{-- Status --}}
        <td class="px-3 py-3">
            @if ($p->status === 'active')
                <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-2 py-0.5 text-[10.5px] font-bold text-mint">
                    <span class="size-1.5 rounded-full bg-mint"></span>
                    Aktif
                </span>
            @else
                <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-0.5 text-[10.5px] font-bold text-gray-500">
                    <span class="size-1.5 rounded-full bg-gray-400"></span>
                    Nonaktif
                </span>
            @endif
        </td>

        {{-- Tanggal --}}
        <td class="hidden px-3 py-3 text-[12px] text-muted lg:table-cell">
            {{ $p->created_at?->diffForHumans() }}
        </td>

        {{-- Aksi --}}
        <td class="px-3 py-3 text-right sm:px-4">
            <div class="flex items-center justify-end gap-1">
                <button
    wire:click="openmodal('jual', {{ $p->id }})"
    class="rounded-lg bg-brand-500 px-3 py-2 text-xs font-semibold text-white"
>
    Catat Penjualan
</button>

                {{-- Detail --}}
                <button
                    wire:click="openmodal('detail', {{ $p->id }})"
                    class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500"
                    title="Detail"
                >
                    👁️
                </button>

                {{-- Edit --}}
                <button
                    wire:click="openmodal('edit', {{ $p->id }})"
                    class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-brand-500 hover:text-brand-500"
                    title="Edit"
                >
                    ✏️
                </button>

                {{-- Hapus --}}
                <button
                    wire:click="openmodal('hapus', {{ $p->id }})"
                    class="grid size-7 place-items-center rounded-md border border-line text-[11px] text-muted transition hover:border-warn hover:text-warn"
                    title="Hapus"
                >
                    🗑️
                </button>

            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="9" class="px-4 py-10 text-center text-sm text-muted">
            Belum ada listing yang ditambahkan.
        </td>
    </tr>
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


{{-- ===================== MODAL LISTING ===================== --}}
{{-- ===================== MODAL LISTING ===================== --}}
@if ($showModal)
    <div
        id="listing-modal-backdrop"
        class="fixed inset-0 z-[9999] overflow-y-auto overscroll-contain bg-ink-900/50 p-2 backdrop-blur-sm sm:p-6"
        wire:click.self="closeModal"
        x-data
        @keydown.escape.window="$wire.closeModal()"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                id="listing-modal-card"
                class="my-auto flex max-h-[calc(100dvh-1rem)] w-full {{ $modalType === 'hapus' ? 'max-w-md' : 'max-w-2xl' }} flex-col overflow-hidden rounded-xl border border-line bg-white shadow-2xl sm:max-h-[calc(100dvh-3rem)] sm:rounded-2xl"
            >

                {{-- HEADER --}}
                <div id="listing-modal-header" class="flex shrink-0 items-start justify-between gap-3 border-b border-line px-4 py-3 sm:px-6 sm:py-4">
                    <div class="flex min-w-0 items-start gap-3">
                        <div class="grid size-9 shrink-0 place-items-center rounded-xl text-base sm:size-10
                            @if ($modalType === 'hapus') bg-danger/10 text-danger
                            @elseif ($modalType === 'detail') bg-info/10 text-info
                            @elseif ($modalType === 'edit') bg-brand-50 text-brand-500
                            @else bg-mint/10 text-mint
                            @endif">
                            @if ($modalType === 'hapus') 🗑
                            @elseif ($modalType === 'detail') 👁️
                            @elseif ($modalType === 'edit') ✏️
                            @else ➕
                            @endif
                        </div>

                        <div class="min-w-0">
                            <h2 class="truncate text-[14.5px] font-bold text-ink-900 sm:text-[15px]">
                                @if ($modalType === 'edit') Edit Listing
                                @elseif ($modalType === 'hapus') Hapus Listing
                                @elseif ($modalType === 'detail') Detail Listing
                                @else Tambah Listing
                                @endif
                            </h2>
                            <p class="mt-0.5 truncate text-[11.5px] text-muted sm:text-[12px]">
                                @if ($modalType === 'hapus') Aksi ini tidak dapat dibatalkan.
                                @elseif ($modalType === 'detail') Informasi lengkap listing.
                                @else Kelola data listing Pasarku.
                                @endif
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="closeModal"
                        aria-label="Tutup"
                        class="grid size-8 shrink-0 place-items-center rounded-lg text-muted transition hover:bg-cream hover:text-danger"
                    >✕</button>
                </div>

                {{-- BODY --}}
                <div id="listing-modal-body" class="min-h-0 flex-1 overflow-y-auto p-4 sm:p-6">

                    @if ($modalType === 'jual' && $selectListing)

    <div class="space-y-5">

        <div>
            <h3 class="text-lg font-bold text-ink-900">
                Catat Penjualan
            </h3>
            <p class="mt-1 text-sm text-muted">
                Masukkan jumlah produk yang berhasil terjual.
            </p>
        </div>

        {{-- Informasi produk --}}
        <div class="rounded-xl border border-line bg-gray-50 p-4">
            <div class="text-sm font-bold text-ink-900">
                {{ $selectListing->name }}
            </div>

            <div class="mt-2 flex justify-between text-sm">
                <span class="text-muted">Harga produk</span>
                <span class="font-semibold">
                    Rp{{ number_format($selectListing->price, 0, ',', '.') }}
                </span>
            </div>

            <div class="mt-1 flex justify-between text-sm">
                <span class="text-muted">Stok tersedia</span>
                <span class="font-semibold">
                    {{ $selectListing->stock }} unit
                </span>
            </div>
        </div>

        {{-- Jumlah terjual --}}
        <div>
            <label class="mb-2 block text-sm font-semibold">
                Jumlah Terjual
            </label>

            <input
                type="number"
                wire:model="quantity"
                min="1"
                max="{{ $selectListing->stock }}"
                class="w-full rounded-lg border border-line px-3 py-2 text-sm outline-none focus:border-brand-500"
            >

            @error('quantity')
                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tanggal penjualan --}}
        <div>
            <label class="mb-2 block text-sm font-semibold">
                Tanggal Penjualan
            </label>

            <input
                type="datetime-local"
                wire:model="sold_at"
                class="w-full rounded-lg border border-line px-3 py-2 text-sm outline-none focus:border-brand-500"
            >

            @error('sold_at')
                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        {{-- Catatan --}}
        <div>
            <label class="mb-2 block text-sm font-semibold">
                Catatan (Opsional)
            </label>

            <textarea
                wire:model="notes"
                rows="3"
                class="w-full rounded-lg border border-line px-3 py-2 text-sm outline-none focus:border-brand-500"
                placeholder="Catatan penjualan..."
            ></textarea>
        </div>

        <div class="flex justify-end gap-2">
            <button
                type="button"
                wire:click="closeModal"
                class="rounded-lg border border-line px-4 py-2 text-sm"
            >
                Batal
            </button>

            <button
                type="button"
                wire:click="catatPenjualan"
                wire:loading.attr="disabled"
                wire:target="catatPenjualan"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white"
            >
                <span wire:loading.remove wire:target="catatPenjualan">
                    Simpan Penjualan
                </span>

                <span wire:loading wire:target="catatPenjualan">
                    Menyimpan...
                </span>
            </button>
        </div>

    </div>

@endif

                    {{-- ============================================================ --}}
                    {{-- ====================== DETAIL ============================== --}}
                    {{-- ============================================================ --}}
                    @if ($modalType === 'detail')
                        <div class="space-y-4">
                            {{-- Ringkasan --}}
                            <div class="flex items-center gap-3.5 rounded-xl border border-line bg-cream/50 p-3.5">
                                <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-linear-to-br from-brand-500 to-brand-400 text-lg font-bold text-white shadow-sm">
                                    {{ strtoupper(substr($selectListing->name ?? 'L', 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="truncate text-sm font-bold text-ink-900">
                                            {{ $selectListing->name ?? '-' }}
                                        </h3>
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10.5px] font-semibold
                                            {{ $selectListing->status === 'active' ? 'bg-mint/15 text-mint' : 'bg-muted/15 text-muted' }}">
                                            {{ ucfirst($selectListing->status ?? '-') }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 truncate font-mono text-[11px] text-muted">
                                        {{ $selectListing->slug ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Info grid --}}
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Kategori</p>
                                    <p class="mt-1 break-words text-[13px] font-semibold text-ink-900">
                                        {{ $selectListing->category?->name ?? '-' }}
                                    </p>
                                </div>
                                <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Brand</p>
                                    <p class="mt-1 break-words text-[13px] font-semibold text-ink-900">
                                        {{ $selectListing->brand?->name ?? '-' }}
                                    </p>
                                </div>
                                <div class="min-w-0 rounded-lg border border-line bg-cream/30 px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Harga</p>
                                    <p class="mt-1 text-[14px] font-bold text-brand-500">
                                        Rp {{ number_format((float) ($selectListing->price ?? 0), 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="min-w-0 rounded-lg border border-line bg-cream/30 px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Stok</p>
                                    <p class="mt-1 text-[14px] font-bold text-ink-900">
                                        {{ number_format((int) ($selectListing->stock ?? 0)) }}
                                    </p>
                                </div>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Deskripsi</p>
                                <p class="mt-1 whitespace-pre-line break-words text-[13px] text-ink-900">
                                    {{ $selectListing->description ?: '-' }}
                                </p>
                            </div>

                            {{-- Kondisi & Meta --}}
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Kondisi</p>
                                    <p class="mt-1 text-[13px] font-semibold text-ink-900">
                                        {{ $selectListing->condition === 'new' ? 'Baru' : 'Bekas' }}
                                    </p>
                                </div>
                                <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Negosiasi</p>
                                    <p class="mt-1 text-[13px] font-semibold text-ink-900">
                                        {{ $selectListing->is_negotiable ? 'Bisa nego' : 'Tidak bisa nego' }}
                                    </p>
                                </div>
                                <div class="min-w-0 rounded-lg border border-line bg-white px-3 py-2.5 sm:col-span-2">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Pemilik Listing</p>
                                    <p class="mt-1 text-[13px] font-semibold text-ink-900">{{ $selectListing->user?->name ?? '-' }}</p>
                                    <p class="text-[11px] text-muted">Toko: {{ $selectListing->store?->name ?? 'Listing pribadi' }}</p>
                                </div>
                                <div class="min-w-0 rounded-lg border border-line bg-cream/30 px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Dibuat</p>
                                    <p class="mt-1 text-[13px] font-semibold text-ink-900">
                                        {{ $selectListing->created_at?->format('d M Y') ?? '-' }}
                                    </p>
                                </div>
                                <div class="min-w-0 rounded-lg border border-line bg-cream/30 px-3 py-2.5">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-muted">Diperbarui</p>
                                    <p class="mt-1 text-[13px] font-semibold text-ink-900">
                                        {{ $selectListing->updated_at?->format('d M Y') ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Galeri --}}
                            <div class="rounded-lg border border-line bg-white p-3">
                                <h3 class="mb-3 text-sm font-bold text-ink-900">Foto Produk</h3>

                                @if ($selectListing->images->isNotEmpty())
                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                        @foreach ($selectListing->images as $image)
                                            <div
                                                wire:key="detail-image-{{ $image->id }}"
                                                class="relative overflow-hidden rounded-xl border border-line"
                                            >
                                                <img
                                                    src="{{ asset('storage/' . $image->image_path) }}"
                                                    alt="{{ $selectListing->name }}"
                                                    class="h-28 w-full object-cover"
                                                >
                                                @if ($image->is_primary)
                                                    <span class="absolute left-2 top-2 rounded-full bg-brand-500 px-2 py-1 text-[10px] font-bold text-white">
                                                        Utama
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="rounded-xl border border-dashed border-line p-6 text-center">
                                        <div class="mb-2 text-3xl">📷</div>
                                        <p class="text-xs text-muted">Belum ada gambar produk.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                    {{-- ============================================================ --}}
                    {{-- ======================== EDIT ============================== --}}
                    {{-- ============================================================ --}}
                    @elseif ($modalType === 'edit')
                        <form id="form-edit-listing" wire:submit="update" class="space-y-4">

                            {{-- Row 1: Nama + Slug --}}
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label for="edit-name" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Nama Listing <span class="text-danger">*</span>
                                    </label>
                                    <input id="edit-name" type="text" wire:model="name"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('name') border-danger @enderror">
                                    @error('name') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="edit-slug" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Slug <span class="text-danger">*</span>
                                    </label>
                                    <input id="edit-slug" type="text" wire:model="slug"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 font-mono text-[12.5px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('slug') border-danger @enderror">
                                    @error('slug') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Row 2: Kategori + Brand --}}
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label for="edit-category" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Kategori <span class="text-danger">*</span>
                                    </label>
                                    <select id="edit-category" wire:model="category_id"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('category_id') border-danger @enderror">
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($kategori as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->parent?->name ? $item->parent->name . ' / ' : '' }}{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="edit-brand" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">Brand</label>
                                    <select id="edit-brand" wire:model="brand_id"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('brand_id') border-danger @enderror">
                                        <option value="">Pilih Brand</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('brand_id') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Row 3: Deskripsi --}}
                            <div class="min-w-0">
                                <label for="edit-description" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Deskripsi <span class="text-danger">*</span>
                                </label>
                                <textarea id="edit-description" rows="2" wire:model="description"
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] leading-relaxed outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('description') border-danger @enderror"></textarea>
                                @error('description') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                            </div>

                            {{-- Row 4: Harga + Stok --}}
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label for="edit-price" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Harga <span class="text-danger">*</span>
                                    </label>
                                    <input id="edit-price" type="number" min="0" wire:model="price"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('price') border-danger @enderror">
                                    @error('price') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="edit-stock" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Stok <span class="text-danger">*</span>
                                    </label>
                                    <input id="edit-stock" type="number" min="0" wire:model="stock"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('stock') border-danger @enderror">
                                    @error('stock') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Row 5: Kondisi / Negosiasi / Status --}}
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                                <div class="min-w-0">
                                    <label for="edit-condition" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Kondisi <span class="text-danger">*</span>
                                    </label>
                                    <select id="edit-condition" wire:model="condition"
                                        class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('condition') border-danger @enderror">
                                        <option value="new">Baru</option>
                                        <option value="used">Bekas</option>
                                    </select>
                                    @error('condition') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="edit-negotiable" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">Negosiasi</label>
                                    <select id="edit-negotiable" wire:model="is_negotiable"
                                        class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                                        <option value="1">Bisa nego</option>
                                        <option value="0">Harga pas</option>
                                    </select>
                                    @error('is_negotiable') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="edit-status" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">Status</label>
                                    <select id="edit-status" wire:model="status"
                                        class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                                        <option value="active">Aktif</option>
                                        <option value="inactive">Nonaktif</option>
                                    </select>
                                    @error('status') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- ==================================================== --}}
                            {{-- FOTO PRODUK (full-width, di luar grid) --}}
                            {{-- ==================================================== --}}
                            <div class="space-y-4 rounded-xl border border-line bg-cream/30 p-3.5">

                                {{-- Foto Lama --}}
                                <div>
                                    <label class="mb-2 block text-[12.5px] font-semibold text-ink-900">
                                        Foto Produk Saat Ini
                                    </label>

                                    @if (!empty($existingImages))
                                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                            @foreach ($existingImages as $image)
                                                <div
                                                    wire:key="existing-image-{{ $image['id'] }}"
                                                    class="relative overflow-hidden rounded-xl border border-line bg-white"
                                                >
                                                    <img
                                                        src="{{ $image['url'] }}"
                                                        alt="Foto produk"
                                                        class="h-28 w-full object-cover"
                                                    >

                                                    @if ($image['is_primary'])
                                                        <span class="absolute left-2 top-2 rounded-full bg-brand-500 px-2 py-1 text-[10px] font-bold text-white">
                                                            Utama
                                                        </span>
                                                    @endif

                                                    <button
                                                        type="button"
                                                        wire:click="hapusFoto({{ $image['id'] }})"
                                                        wire:confirm="Yakin ingin menghapus foto ini?"
                                                        wire:loading.attr="disabled"
                                                        wire:target="hapusFoto({{ $image['id'] }})"
                                                        class="absolute right-2 top-2 flex size-7 items-center justify-center rounded-full bg-red-500 text-white shadow transition hover:bg-red-600 disabled:opacity-50"
                                                        title="Hapus foto"
                                                    >
                                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M3 6h18"/>
                                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                                            <line x1="10" y1="11" x2="10" y2="17"/>
                                                            <line x1="14" y1="11" x2="14" y2="17"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="rounded-lg border border-dashed border-line bg-white p-5 text-center">
                                            <div class="mb-1 text-2xl">📷</div>
                                            <p class="text-xs text-muted">Belum ada foto produk.</p>
                                        </div>
                                    @endif
                                </div>

                                {{-- Upload Foto Baru --}}
                                <div>
                                    <label for="edit-product-images" class="mb-2 block text-[12.5px] font-semibold text-ink-900">
                                        Tambahkan Foto Baru
                                    </label>

                                    <input
                                        id="edit-product-images"
                                        type="file"
                                        wire:model="images"
                                        multiple
                                        accept="image/png,image/jpeg,image/webp"
                                        class="w-full rounded-lg border border-line bg-white p-2 text-sm"
                                    >

                                    @error('images') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                                    @error('images.*') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror

                                    <div wire:loading wire:target="images" class="mt-2 text-xs text-brand-500">
                                        Mengunggah gambar...
                                    </div>

                                    @if (!empty($images))
                                        <div class="mt-3 grid grid-cols-3 gap-3">
                                            @foreach ($images as $image)
                                                <div wire:key="edit-preview-{{ $loop->index }}">
                                                    <img
                                                        src="{{ $image->temporaryUrl() }}"
                                                        class="h-24 w-full rounded-lg border border-line object-cover"
                                                    >
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <p class="mt-2 text-[11px] text-muted">
                                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 foto per listing.
                                    </p>
                                </div>
                            </div>
                        </form>

                    {{-- ============================================================ --}}
                    {{-- ======================= TAMBAH ============================= --}}
                    {{-- ============================================================ --}}
                    @elseif ($modalType === 'tambah')
                        <form id="form-tambah-listing" wire:submit="tambah" class="space-y-4">

                            {{-- Row 1: Nama + Slug --}}
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label for="add-name" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Nama Listing <span class="text-danger">*</span>
                                    </label>
                                    <input id="add-name" type="text" wire:model="name" placeholder="Contoh: Laptop Lenovo ThinkPad"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('name') border-danger @enderror">
                                    @error('name') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="add-slug" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Slug <span class="text-danger">*</span>
                                    </label>
                                    <input id="add-slug" type="text" wire:model="slug" placeholder="laptop-lenovo-thinkpad"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 font-mono text-[12.5px] placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('slug') border-danger @enderror">
                                    @error('slug') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Row 2: Kategori + Brand --}}
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label for="add-category" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Kategori <span class="text-danger">*</span>
                                    </label>
                                    <select id="add-category" wire:model="category_id"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('category_id') border-danger @enderror">
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($kategori as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->parent?->name ? $item->parent->name . ' / ' : '' }}{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="add-brand" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">Brand</label>
                                    <select id="add-brand" wire:model="brand_id"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('brand_id') border-danger @enderror">
                                        <option value="">Pilih Brand</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('brand_id') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Row 3: Deskripsi --}}
                            <div class="min-w-0">
                                <label for="add-description" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                    Deskripsi <span class="text-danger">*</span>
                                </label>
                                <textarea id="add-description" rows="2" wire:model="description" placeholder="Deskripsikan listing..."
                                    class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] leading-relaxed placeholder:text-muted/60 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('description') border-danger @enderror"></textarea>
                                @error('description') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                            </div>

                            {{-- Row 4: Harga + Stok --}}
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label for="add-price" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Harga <span class="text-danger">*</span>
                                    </label>
                                    <input id="add-price" type="number" min="0" wire:model="price" placeholder="2500000"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('price') border-danger @enderror">
                                    @error('price') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="add-stock" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Stok <span class="text-danger">*</span>
                                    </label>
                                    <input id="add-stock" type="number" min="0" wire:model="stock" placeholder="1"
                                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('stock') border-danger @enderror">
                                    @error('stock') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Row 5: Kondisi / Negosiasi / Status --}}
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                                <div class="min-w-0">
                                    <label for="add-condition" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">
                                        Kondisi <span class="text-danger">*</span>
                                    </label>
                                    <select id="add-condition" wire:model="condition"
                                        class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('condition') border-danger @enderror">
                                        <option value="new">Baru</option>
                                        <option value="used">Bekas</option>
                                    </select>
                                    @error('condition') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="add-negotiable" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">Negosiasi</label>
                                    <select id="add-negotiable" wire:model="is_negotiable"
                                        class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                                        <option value="1">Bisa nego</option>
                                        <option value="0">Harga pas</option>
                                    </select>
                                    @error('is_negotiable') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="min-w-0">
                                    <label for="add-status" class="mb-1.5 block text-[12.5px] font-semibold text-ink-900">Status</label>
                                    <select id="add-status" wire:model="status"
                                        class="w-full rounded-lg border border-line bg-white px-3 py-2 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                                        <option value="active">Aktif</option>
                                        <option value="inactive">Nonaktif</option>
                                    </select>
                                    @error('status') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- ==================================================== --}}
                            {{-- FOTO PRODUK (full-width, di luar grid) --}}
                            {{-- ==================================================== --}}
                            <div class="rounded-xl border border-line bg-cream/30 p-3.5">
                                <label for="add-product-images" class="mb-2 block text-[12.5px] font-semibold text-ink-900">
                                    Foto Produk (Maksimal 5)
                                </label>

                                <input
                                    id="add-product-images"
                                    type="file"
                                    wire:model="images"
                                    multiple
                                    accept="image/png,image/jpeg,image/webp"
                                    class="w-full rounded-lg border border-line bg-white p-2 text-sm"
                                >

                                @error('images') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                                @error('images.*') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror

                                <div wire:loading wire:target="images" class="mt-2 text-xs text-brand-500">
                                    Mengunggah gambar...
                                </div>

                                @if (!empty($images))
                                    <div class="mt-3 grid grid-cols-3 gap-3">
                                        @foreach ($images as $image)
                                            <div wire:key="add-preview-{{ $loop->index }}">
                                                <img
                                                    src="{{ $image->temporaryUrl() }}"
                                                    class="h-24 w-full rounded-lg border border-line object-cover"
                                                >
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <p class="mt-2 text-[11px] text-muted">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 foto per listing.
                                </p>
                            </div>
                        </form>

                    {{-- ============================================================ --}}
                    {{-- ======================== HAPUS ============================= --}}
                    {{-- ============================================================ --}}
                    @elseif ($modalType === 'hapus')
                        <div class="text-center">
                            <div class="mx-auto mb-3 grid size-13 place-items-center rounded-full bg-danger/10 text-2xl text-danger">🗑</div>
                            <h3 class="text-sm font-bold text-ink-900">Hapus Listing Ini?</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-muted">
                                Listing <strong class="text-ink-900">{{ $selectListing->name ?? '' }}</strong> akan dihapus permanen dan tidak bisa dikembalikan.
                            </p>
                        </div>
                    @endif

                </div>

                {{-- FOOTER --}}
                <div id="listing-modal-footer" class="flex shrink-0 flex-col-reverse gap-2 border-t border-line bg-white px-4 py-3 sm:flex-row sm:justify-end sm:px-6 sm:py-3.5">
                    @if ($modalType === 'detail')
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="w-full rounded-lg bg-brand-500 px-5 py-2 text-[12.5px] font-semibold text-white transition hover:bg-brand-600 sm:w-auto"
                        >Tutup</button>

                    @elseif ($modalType === 'edit')
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="w-full rounded-lg border border-line px-4 py-2 text-[12.5px] font-semibold text-muted transition hover:bg-cream sm:w-auto"
                        >Batal</button>
                        <button
                            type="submit"
                            form="form-edit-listing"
                            wire:loading.attr="disabled"
                            wire:target="update"
                            class="w-full rounded-lg bg-brand-500 px-4 py-2 text-[12.5px] font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50 sm:w-auto"
                        >
                            <span wire:loading.remove wire:target="update">Simpan Perubahan</span>
                            <span wire:loading wire:target="update">Menyimpan...</span>
                        </button>

                    @elseif ($modalType === 'tambah')
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="w-full rounded-lg border border-line px-4 py-2 text-[12.5px] font-semibold text-muted transition hover:bg-cream sm:w-auto"
                        >Batal</button>
                        <button
                            type="submit"
                            form="form-tambah-listing"
                            wire:loading.attr="disabled"
                            wire:target="tambah"
                            class="w-full rounded-lg bg-brand-500 px-4 py-2 text-[12.5px] font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50 sm:w-auto"
                        >
                            <span wire:loading.remove wire:target="tambah">Tambah Listing</span>
                            <span wire:loading wire:target="tambah">Menyimpan...</span>
                        </button>

                    @elseif ($modalType === 'hapus')
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="w-full rounded-lg border border-line px-4 py-2 text-[12.5px] font-semibold text-muted transition hover:bg-cream sm:w-auto"
                        >Batal</button>
                        <button
                            type="button"
                            wire:click="hapus"
                            wire:loading.attr="disabled"
                            wire:target="hapus"
                            class="w-full rounded-lg bg-danger px-4 py-2 text-[12.5px] font-semibold text-white transition hover:bg-danger/90 disabled:opacity-50 sm:w-auto"
                        >
                            <span wire:loading.remove wire:target="hapus">Ya, Hapus</span>
                            <span wire:loading wire:target="hapus">Menghapus...</span>
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endif

</div>
