<?php

use App\Models\subscribe_plans;
use Livewire\Component;
use Illuminate\Support\Str;

new class extends Component
{
    // ================= MODAL =================
    public $showModal = false;
    public $modalType = null;
    public $selectedUser = null;

    // ================= FORM =================
    public $name;
    public $slug;
    public $description;
    public $price = 0;
    public $duration_days = 30;
    public $trial_days = 0;
    public $product_limit;
    public $features = [];
    public $is_active = 1;

    public function openmodal($type, $userId = null)
    {
        $this->resetValidation();
        $this->resetForm();

        $this->showModal = true;
        $this->modalType = $type;

        if (in_array($type, ['edit', 'detail', 'hapus'])) {
            $data = subscribe_plans::findOrFail($userId);
            $this->selectedUser = $data;

            if ($type === 'edit') {
                $this->name          = $data->name;
                $this->slug          = $data->slug;
                $this->description   = $data->description;
                $this->price         = $data->price;
                $this->duration_days = $data->duration_days;
                $this->trial_days    = $data->trial_days;
                $this->product_limit = $data->product_limit;
                $this->features      = is_array($data->features) ? $data->features : [];
                $this->is_active     = (int) $data->is_active;
            }
        }
    }

    public function closeModal()
    {
        $this->showModal    = false;
        $this->modalType    = null;
        $this->selectedUser = null;

        $this->resetForm();
        $this->resetValidation();
    }

    private function resetForm()
    {
        $this->name          = null;
        $this->slug          = null;
        $this->description   = null;
        $this->price         = 0;
        $this->duration_days = 30;
        $this->trial_days    = 0;
        $this->product_limit = null;
        $this->features      = [];
        $this->is_active     = 1;
    }

    // ================= FITUR DINAMIS =================
    public function tambahFitur()
    {
        $this->features[] = '';
    }

    public function hapusFitur($index)
    {
        unset($this->features[$index]);
        $this->features = array_values($this->features);
    }

public function simpan()
{
    $validated = $this->validate([
        'name'          => 'required|string|max:255',
        'description'   => 'nullable|string',
        'price'         => 'required|numeric|min:0',
        'duration_days' => 'required|integer|min:1',
        'trial_days'    => 'required|integer|min:0',
        'product_limit' => 'nullable|integer|min:1',
        'features'      => 'nullable|array',
        'features.*'    => 'nullable|string|max:255',
        'is_active'     => 'required|boolean',
    ]);

    // Generate slug otomatis
    $slug = Str::slug($this->name);

    if (subscribe_plans::where('slug', $slug)->exists()) {
        $slug .= '-' . Str::lower(Str::random(5));
    }

    $validated['slug'] = $slug;

    // Simpan fitur sebagai array JSON
    $validated['features'] = array_values(
        array_filter($this->features, fn ($f) => trim((string) $f) !== '')
    );

    subscribe_plans::create($validated);

    session()->flash('success', 'Paket langganan berhasil ditambahkan!');

    $this->closeModal();
}

    public function update()
    {
        $validated = $this->validate([
            'name'          => 'required|string|max:255',
            'slug'          => 'required|string|max:255|unique:subscription_plans,slug,' . $this->selectedUser->id,
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'trial_days'    => 'required|integer|min:0',
            'product_limit' => 'nullable|integer|min:1',
            'features'      => 'nullable|array',
            'features.*'    => 'nullable|string|max:255',
            'is_active'     => 'required|boolean',
        ]);

        $validated['features'] = array_values(
            array_filter($this->features, fn ($f) => trim((string) $f) !== '')
        );

        subscribe_plans::findOrFail($this->selectedUser->id)->update($validated);

        session()->flash('success', 'Paket langganan berhasil diperbarui!');
        $this->closeModal();
    }

    public function hapus()
    {
        subscribe_plans::findOrFail($this->selectedUser->id)->delete();

        session()->flash('success', 'Paket langganan berhasil dihapus!');
        $this->closeModal();
    }

    public function render()
    {
        return $this->view([
            'data' => subscribe_plans::latest()->get(),
        ])->layout('layouts.admin');
    }
};
?>



<div>

    {{-- It is never too late to be what you might have been. - George Eliot --}}

    {{-- overlay mobile --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-ink-900/50 backdrop-blur-sm lg:hidden"></div>

    @include('asidebar')

    <div class="lg:pl-64">

        {{-- topbar --}}
        <header class="sticky top-0 z-30 border-b border-line bg-cream/90 backdrop-blur-lg">
            <div class="flex h-14 items-center gap-3 px-4 sm:px-6">
                <button onclick="openSidebar()" class="grid size-9 place-items-center rounded-lg border border-line bg-white text-sm lg:hidden">☰</button>
                <div class="hidden items-center gap-2 text-[13px] text-muted sm:flex">
                    <span>Admin</span><span class="text-muted/40">/</span>
                    <span>Langganan</span><span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Paket</span>
                </div>
                <div class="ml-auto flex items-center gap-2">
                    <button class="relative grid size-9 place-items-center rounded-lg border border-line bg-white text-sm transition hover:border-brand-500">
                        🔔
                        <span class="absolute -right-1 -top-1 grid size-4 place-items-center rounded-full bg-danger text-[9px] font-bold text-white">3</span>
                    </button>
                    <div class="grid size-9 place-items-center rounded-lg bg-gradient-to-br from-ink-800 to-ink-900 text-[11px] font-bold text-white">AD</div>
                </div>
            </div>
        </header>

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
                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl">Paket Langganan</h1>
                    <p class="mt-0.5 text-[13px] text-muted">Kelola paket sewa aplikasi untuk penjual.</p>
                </div>
                <button wire:click="openmodal('tambah')" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-[13px] font-semibold text-white shadow-[0_6px_18px_rgba(255,107,53,.3)] transition hover:-translate-y-0.5 hover:bg-brand-600">
                    <span class="text-base leading-none">+</span> Buat Paket Baru
                </button>
            </div>

            {{-- summary --}}
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Total Paket</div>
                            <div class="mt-1 text-2xl font-extrabold">{{ $data->count() }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-brand-50 text-base text-brand-500">📦</span>
                    </div>
                </div>
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Paket Aktif</div>
                            <div class="mt-1 text-2xl font-extrabold text-mint">{{ $data->where('is_active', 1)->count() }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-mint/10 text-base text-mint">✓</span>
                    </div>
                </div>
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Paket Nonaktif</div>
                            <div class="mt-1 text-2xl font-extrabold text-muted">{{ $data->where('is_active', 0)->count() }}</div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-muted/10 text-base text-muted">⏸</span>
                    </div>
                </div>
                <div class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[12px] font-medium text-muted">Harga Termurah</div>
                            <div class="mt-1 text-2xl font-extrabold text-brand-500">
                                Rp {{ number_format($data->min('price') ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="grid size-9 place-items-center rounded-lg bg-warn/10 text-base text-warn">💰</span>
                    </div>
                </div>
            </div>

            {{-- grid paket --}}
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($data as $plan)
                    @php $isFeatured = $plan->is_active && $loop->first; @endphp

                    <div class="relative flex flex-col overflow-hidden rounded-2xl border {{ $isFeatured ? 'border-2 border-brand-500 shadow-[0_12px_40px_rgba(255,107,53,.12)]' : 'border-line bg-white hover:border-brand-500/40 hover:shadow-[0_12px_40px_rgba(20,20,43,.06)]' }} bg-white transition">

                        {{-- badge --}}
                        @if ($isFeatured)
                            <div class="absolute right-0 top-4 rounded-l-full bg-brand-500 px-3 py-1 text-[10px] font-bold text-white shadow-sm">
                                ⭐ REKOMENDASI
                            </div>
                        @endif

                        @if (! $plan->is_active)
                            <div class="absolute right-0 top-4 rounded-l-full bg-muted px-3 py-1 text-[10px] font-bold text-white shadow-sm">
                                NONAKTIF
                            </div>
                        @endif

                        {{-- header --}}
                        <div class="border-b border-line {{ $isFeatured ? 'bg-gradient-to-br from-brand-50 to-brand-100/50' : 'bg-cream/40' }} p-5">
                            <div class="mb-3 flex items-center gap-2.5">
                                <div class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-400 text-lg text-white shadow-[0_6px_18px_rgba(255,107,53,.35)]">
                                    {{ $plan->trial_days > 0 ? '🎁' : '🚀' }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate text-[15px] font-extrabold">{{ $plan->name }}</h3>
                                    <div class="text-[11px] text-muted">
                                        @if ($plan->trial_days > 0)
                                            Trial {{ $plan->trial_days }} hari
                                        @else
                                            {{ $plan->duration_days }} hari
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-baseline gap-1">
                                <span class="text-sm font-bold text-ink-900">Rp</span>
                                <span class="text-3xl font-extrabold tracking-tight text-ink-900">{{ number_format($plan->price, 0, ',', '.') }}</span>
                                <span class="text-[13px] text-muted">/{{ $plan->duration_days }} hari</span>
                            </div>

                            <div class="mt-3 flex items-center justify-between text-[11.5px]">
                                <span class="inline-flex items-center gap-1 rounded-full {{ $plan->is_active ? 'bg-mint/10 text-mint' : 'bg-muted/10 text-muted' }} px-2 py-0.5 font-bold">
                                    <span class="size-1.5 rounded-full {{ $plan->is_active ? 'bg-mint' : 'bg-muted' }}"></span>
                                    {{ $plan->is_active ? 'AKTIF' : 'NONAKTIF' }}
                                </span>
                                <span class="text-muted">
                                    {{ $plan->product_limit ? 'Maks '.$plan->product_limit.' produk' : 'Produk unlimited' }}
                                </span>
                            </div>
                        </div>

                        {{-- body --}}
                        <div class="flex flex-1 flex-col p-5">
                            <div class="mb-3 text-[11px] font-bold uppercase tracking-wider text-muted">Fitur</div>

                            <ul class="flex-1 space-y-2.5 text-[13px]">
                                @forelse ((array) $plan->features as $feature)
                                    <li class="flex items-start gap-2.5">
                                        <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-mint/10 text-[10px] font-bold text-mint">✓</span>
                                        <span class="min-w-0 break-words">{{ $feature }}</span>
                                    </li>
                                @empty
                                    <li class="text-[12px] text-muted italic">Belum ada fitur</li>
                                @endforelse
                            </ul>

                            {{-- actions --}}
                            <div class="mt-4 flex items-center gap-2 border-t border-line pt-4">
                                <button wire:click="openmodal('edit', {{ $plan->id }})" class="flex-1 rounded-lg {{ $isFeatured ? 'bg-brand-500 text-white hover:bg-brand-600' : 'border border-line text-ink-900 hover:border-brand-500 hover:text-brand-500' }} px-3 py-2 text-[12px] font-semibold transition">
                                    Edit Paket
                                </button>
                                <button wire:click="openmodal('hapus', {{ $plan->id }})" class="grid size-9 place-items-center rounded-lg border border-line text-[12px] text-muted transition hover:border-danger hover:text-danger" title="Hapus">
                                    🗑
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-line bg-white py-16 text-center">
                        <div class="mb-3 text-5xl">📦</div>
                        <h3 class="text-lg font-bold">Belum ada paket langganan</h3>
                        <p class="mt-1 text-sm text-muted">Yuk, buat paket pertama kamu.</p>
                        <button wire:click="openmodal('tambah')" class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-4 py-2 text-[12.5px] font-semibold text-white transition hover:bg-brand-600">
                            + Buat Paket
                        </button>
                    </div>
                @endforelse
            </div>

            {{-- info --}}
            <div class="mt-4 flex items-start gap-3 rounded-xl border border-line bg-brand-50/50 p-4 text-[12.5px]">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-[11px] text-white">ℹ️</span>
                <div class="text-ink-800/90">
                    <strong class="text-brand-600">Info:</strong> Paket yang dinonaktifkan tidak muncul di halaman pilihan paket penjual.
                </div>
            </div>

        </main>

        <footer class="mt-6 border-t border-line bg-white py-4">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 text-[12px] text-muted sm:px-6">
                <span>© 2026 Pasarku Admin. All rights reserved.</span>
                <div class="flex gap-5">
                    <a href="#" class="hover:text-brand-500">Bantuan</a>
                    <a href="#" class="hover:text-brand-500">Syarat</a>
                    <a href="#" class="hover:text-brand-500">Privasi</a>
                </div>
            </div>
        </footer>
    </div>

    {{-- ===================== MODAL ===================== --}}
    @if ($showModal)
        <div
            class="fixed inset-0 z-[100] flex items-end justify-center bg-ink-900/50 p-0 backdrop-blur-sm sm:items-center sm:p-4"
            wire:click.self="closeModal"
            x-data
            @keydown.escape.window="$wire.closeModal()"
        >
            {{-- wrapper modal --}}
            <div class="flex max-h-[92dvh] w-full flex-col overflow-hidden rounded-t-2xl border border-line bg-white shadow-2xl sm:max-h-[calc(100dvh-2rem)] sm:max-w-lg sm:rounded-2xl">

                {{-- HEADER --}}
                <div class="flex shrink-0 items-start justify-between gap-3 border-b border-line px-4 py-3.5 sm:px-5 sm:py-4">
                    <div class="flex min-w-0 items-start gap-3">
                        <div class="grid size-9 shrink-0 place-items-center rounded-lg
                            @if ($modalType === 'hapus') bg-danger/10 text-danger
                            @elseif ($modalType === 'detail') bg-info/10 text-info
                            @elseif ($modalType === 'edit') bg-brand-50 text-brand-500
                            @else bg-mint/10 text-mint
                            @endif
                            text-base sm:size-10">
                            @if ($modalType === 'hapus') 🗑
                            @elseif ($modalType === 'detail') 👁️
                            @elseif ($modalType === 'edit') ✏️
                            @else ➕
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h2 class="truncate text-[14.5px] font-bold text-ink-900 sm:text-[15px]">
                                @if ($modalType === 'edit') Edit Paket
                                @elseif ($modalType === 'hapus') Hapus Paket
                                @elseif ($modalType === 'detail') Detail Paket
                                @else Tambah Paket
                                @endif
                            </h2>
                            <p class="mt-0.5 truncate text-[11.5px] text-muted sm:text-[12px]">
                                @if ($modalType === 'hapus') Aksi ini tidak dapat dibatalkan.
                                @elseif ($modalType === 'detail') Informasi lengkap paket.
                                @else Kelola data paket langganan.
                                @endif
                            </p>
                        </div>
                    </div>

                    <button wire:click="closeModal" class="grid size-8 shrink-0 place-items-center rounded-lg text-muted transition hover:bg-cream hover:text-danger">
                        ✕
                    </button>
                </div>

                {{-- BODY (scrollable) --}}
                <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-4 sm:p-5">

                    {{-- ================= DETAIL ================= --}}
                    @if ($modalType === 'detail')
                        <div class="space-y-3">
                            <div class="rounded-xl border border-line bg-white p-3">
                                <div class="text-[10.5px] font-bold uppercase tracking-wide text-muted">Nama Paket</div>
                                <div class="mt-1 text-[13px] font-semibold">{{ $selectedUser->name }}</div>
                            </div>
                            <div class="rounded-xl border border-line bg-white p-3">
                                <div class="text-[10.5px] font-bold uppercase tracking-wide text-muted">Harga</div>
                                <div class="mt-1 text-[15px] font-extrabold text-brand-500">Rp {{ number_format($selectedUser->price, 0, ',', '.') }}</div>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="rounded-xl border border-line bg-white p-3">
                                    <div class="text-[10.5px] font-bold uppercase tracking-wide text-muted">Durasi</div>
                                    <div class="mt-1 text-[13px] font-semibold">{{ $selectedUser->duration_days }} hari</div>
                                </div>
                                <div class="rounded-xl border border-line bg-white p-3">
                                    <div class="text-[10.5px] font-bold uppercase tracking-wide text-muted">Trial</div>
                                    <div class="mt-1 text-[13px] font-semibold">{{ $selectedUser->trial_days }} hari</div>
                                </div>
                            </div>
                            <div class="rounded-xl border border-line bg-white p-3">
                                <div class="text-[10.5px] font-bold uppercase tracking-wide text-muted">Batas Produk</div>
                                <div class="mt-1 text-[13px] font-semibold">{{ $selectedUser->product_limit ?? 'Tidak terbatas' }}</div>
                            </div>
                            <div class="rounded-xl border border-line bg-white p-3">
                                <div class="text-[10.5px] font-bold uppercase tracking-wide text-muted">Fitur</div>
                                <ul class="mt-1.5 space-y-1.5">
                                    @forelse ((array) $selectedUser->features as $feature)
                                        <li class="flex items-start gap-2 text-[12.5px]">
                                            <span class="mt-0.5 grid size-4 shrink-0 place-items-center rounded-full bg-mint/15 text-[9px] font-bold text-mint">✓</span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @empty
                                        <li class="text-[12px] italic text-muted">Belum ada fitur</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                    {{-- ================= EDIT ================= --}}
                    @elseif ($modalType === 'edit')
                        <form wire:submit="update" class="space-y-3.5">
                            <div>
                                <label class="mb-1.5 block text-[12px] font-semibold">Nama Paket <span class="text-danger">*</span></label>
                                <input type="text" wire:model="name" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                                @error('name') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-[12px] font-semibold">Slug <span class="text-danger">*</span></label>
                                <input type="text" wire:model="slug" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 font-mono text-[12.5px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                                @error('slug') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-[12px] font-semibold">Deskripsi</label>
                                <textarea rows="2" wire:model="description" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1.5 block text-[12px] font-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" min="0" wire:model="price" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                    @error('price') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-[12px] font-semibold">Durasi (Hari) <span class="text-danger">*</span></label>
                                    <input type="number" min="1" wire:model="duration_days" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                    @error('duration_days') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1.5 block text-[12px] font-semibold">Trial (Hari)</label>
                                    <input type="number" min="0" wire:model="trial_days" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-[12px] font-semibold">Batas Produk</label>
                                    <input type="number" min="1" wire:model="product_limit" placeholder="Unlimited" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                </div>
                            </div>

                            {{-- fitur --}}
                            <div class="rounded-xl border border-line bg-cream/30 p-3">
                                <div class="mb-2 flex items-center justify-between">
                                    <label class="text-[12px] font-semibold">Fitur Paket</label>
                                    <button type="button" wire:click="tambahFitur" class="text-[11.5px] font-semibold text-brand-500 hover:text-brand-600">+ Tambah</button>
                                </div>
                                <div class="space-y-2">
                                    @forelse ($features as $index => $feature)
                                        <div class="flex items-center gap-2" wire:key="edit-feat-{{ $index }}">
                                            <input type="text" wire:model="features.{{ $index }}" class="min-w-0 flex-1 rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] outline-none focus:border-brand-500">
                                            <button type="button" wire:click="hapusFitur({{ $index }})" class="grid size-8 shrink-0 place-items-center rounded-lg border border-line text-danger transition hover:bg-danger/10">✕</button>
                                        </div>
                                    @empty
                                        <div class="text-center text-[11.5px] italic text-muted py-2">Belum ada fitur</div>
                                    @endforelse
                                </div>
                            </div>

                            {{-- status --}}
                            <div>
                                <label class="mb-1.5 block text-[12px] font-semibold">Status</label>
                                <select wire:model="is_active" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>

                            <div class="flex flex-col-reverse gap-2 border-t border-line pt-4 sm:flex-row sm:justify-end">
                                <button type="button" wire:click="closeModal" class="w-full rounded-lg border border-line px-4 py-2.5 text-[12.5px] font-semibold text-muted hover:bg-cream sm:w-auto">Batal</button>
                                <button type="submit" wire:loading.attr="disabled" wire:target="update" class="w-full rounded-lg bg-brand-500 px-4 py-2.5 text-[12.5px] font-semibold text-white hover:bg-brand-600 disabled:opacity-50 sm:w-auto">
                                    <span wire:loading.remove wire:target="update">Simpan Perubahan</span>
                                    <span wire:loading wire:target="update">Menyimpan...</span>
                                </button>
                            </div>
                        </form>

                    {{-- ================= TAMBAH ================= --}}
                    @elseif ($modalType === 'tambah')
                        <form wire:submit="simpan" class="space-y-3.5">
                            <div>
                                <label class="mb-1.5 block text-[12px] font-semibold">Nama Paket <span class="text-danger">*</span></label>
                                <input type="text" wire:model="name" placeholder="Basic / Premium" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                                @error('name') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                            </div>
                            {{-- <div>
                                <label class="mb-1.5 block text-[12px] font-semibold">Slug <span class="text-danger">*</span></label>
                                <input type="text" wire:model="slug" placeholder="basic" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 font-mono text-[12.5px] outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
                                @error('slug') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                            </div> --}}
                            <div>
                                <label class="mb-1.5 block text-[12px] font-semibold">Deskripsi</label>
                                <textarea rows="2" wire:model="description" placeholder="Deskripsi paket…" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1.5 block text-[12px] font-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" min="0" wire:model="price" placeholder="15000" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                    @error('price') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-[12px] font-semibold">Durasi (Hari) <span class="text-danger">*</span></label>
                                    <input type="number" min="1" wire:model="duration_days" placeholder="30" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                    @error('duration_days') <span class="mt-1 block text-[11.5px] text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1.5 block text-[12px] font-semibold">Trial (Hari)</label>
                                    <input type="number" min="0" wire:model="trial_days" placeholder="0" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-[12px] font-semibold">Batas Produk</label>
                                    <input type="number" min="1" wire:model="product_limit" placeholder="Unlimited" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                </div>
                            </div>

                            {{-- fitur --}}
                            <div class="rounded-xl border border-line bg-cream/30 p-3">
                                <div class="mb-2 flex items-center justify-between">
                                    <label class="text-[12px] font-semibold">Fitur Paket</label>
                                    <button type="button" wire:click="tambahFitur" class="text-[11.5px] font-semibold text-brand-500 hover:text-brand-600">+ Tambah</button>
                                </div>
                                <div class="space-y-2">
                                    @forelse ($features as $index => $feature)
                                        <div class="flex items-center gap-2" wire:key="add-feat-{{ $index }}">
                                            <input type="text" wire:model="features.{{ $index }}" placeholder="Contoh: Statistik kunjungan" class="min-w-0 flex-1 rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] outline-none focus:border-brand-500">
                                            <button type="button" wire:click="hapusFitur({{ $index }})" class="grid size-8 shrink-0 place-items-center rounded-lg border border-line text-danger transition hover:bg-danger/10">✕</button>
                                        </div>
                                    @empty
                                        <div class="text-center text-[11.5px] italic text-muted py-2">Belum ada fitur. Klik + Tambah.</div>
                                    @endforelse
                                </div>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-[12px] font-semibold">Status</label>
                                <select wire:model="is_active" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 text-[13px] outline-none focus:border-brand-500">
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>

                            <div class="flex flex-col-reverse gap-2 border-t border-line pt-4 sm:flex-row sm:justify-end">
                                <button type="button" wire:click="closeModal" class="w-full rounded-lg border border-line px-4 py-2.5 text-[12.5px] font-semibold text-muted hover:bg-cream sm:w-auto">Batal</button>
                                <button type="submit" wire:loading.attr="disabled" wire:target="simpan" class="w-full rounded-lg bg-brand-500 px-4 py-2.5 text-[12.5px] font-semibold text-white hover:bg-brand-600 disabled:opacity-50 sm:w-auto">
                                    <span wire:loading.remove wire:target="simpan">Simpan Paket</span>
                                    <span wire:loading wire:target="simpan">Menyimpan...</span>
                                </button>
                            </div>
                        </form>

                    {{-- ================= HAPUS ================= --}}
                    @elseif ($modalType === 'hapus')
                        <div class="space-y-4">
                            <div class="rounded-xl border border-danger/30 bg-danger/5 p-3.5">
                                <div class="flex items-start gap-2.5">
                                    <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-danger text-[11px] font-bold text-white">!</span>
                                    <div>
                                        <div class="text-[13px] font-semibold text-danger">Konfirmasi Hapus</div>
                                        <p class="mt-0.5 text-[12px] text-ink-800/90">Data yang dihapus tidak dapat dikembalikan.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-xl border border-line bg-white p-3.5">
                                <div class="text-[10.5px] font-bold uppercase tracking-wide text-muted">Paket yang akan dihapus</div>
                                <div class="mt-2 text-[14px] font-bold">{{ $selectedUser->name }}</div>
                                <div class="mt-0.5 text-[12px] text-muted">Rp {{ number_format($selectedUser->price, 0, ',', '.') }} / {{ $selectedUser->duration_days }} hari</div>
                            </div>
                            <div class="flex flex-col-reverse gap-2 border-t border-line pt-4 sm:flex-row sm:justify-end">
                                <button type="button" wire:click="closeModal" class="w-full rounded-lg border border-line px-4 py-2.5 text-[12.5px] font-semibold text-muted hover:bg-cream sm:w-auto">Batal</button>
                                <button type="button" wire:click="hapus" wire:loading.attr="disabled" wire:target="hapus" class="w-full rounded-lg bg-danger px-4 py-2.5 text-[12.5px] font-semibold text-white hover:bg-danger/90 disabled:opacity-50 sm:w-auto">
                                    <span wire:loading.remove wire:target="hapus">Ya, Hapus</span>
                                    <span wire:loading wire:target="hapus">Menghapus...</span>
                                </button>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    @endif

</div>
