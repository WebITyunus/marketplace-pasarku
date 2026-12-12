<?php

use App\Models\subscribe_plans;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component
{
    public $plan;
    public $store;
    public $owner;

    public function mount($planId)
    {
        // Ambil paket yang dipilih
        $this->plan = subscribe_plans::query()
            ->where('is_active', true)
            ->findOrFail($planId);

        $this->owner = Auth::user();

        $this->store = $this->owner->usertoko;

        abort_unless($this->store, 404);
    }

    /**
     * Proses pembayaran langganan melalui Midtrans.
     */
    public function bayarSekarang(MidtransService $midtrans)
    {
        // Pastikan harga paket valid
        $amount = (int) round((float) $this->plan->price);

        if ($amount <= 0) {
            $this->addError('payment', 'Harga paket tidak valid.');
            return;
        }

        // Buat nomor invoice unik
        $invoice = 'PSK-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6));

        // Buat data langganan dan pembayaran
        $data = DB::transaction(function () use ($amount, $invoice) {

            $subscriptionId = DB::table('store_subscriptions')->insertGetId([
                'store_id' => $this->store->id,
                'subscription_plan_id' => $this->plan->id,
                'price' => $amount,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $paymentId = DB::table('subscription_payments')->insertGetId([
                'store_subscription_id' => $subscriptionId,
                'invoice_number' => $invoice,
                'amount' => $amount,
                'payment_method' => 'midtrans_snap',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'subscription_id' => $subscriptionId,
                'payment_id' => $paymentId,
            ];
        });

        try {
            // Minta Snap Token ke Midtrans
            $result = $midtrans->createTransaction([
                'transaction_details' => [
                    'order_id' => $invoice,
                    'gross_amount' => $amount,
                ],

                'item_details' => [
                    [
                        'id' => (string) $this->plan->id,
                        'price' => $amount,
                        'quantity' => 1,
                        'name' => $this->plan->name,
                    ],
                ],

                'customer_details' => [
                    'first_name' => $this->owner->name,
                    'email' => $this->owner->email,
                ],
            ]);

            // Simpan Snap Token dan URL pembayaran
            DB::table('subscription_payments')
                ->where('id', $data['payment_id'])
                ->update([
                    'snap_token' => $result['token'],
                    'payment_url' => $result['redirect_url'],
                    'updated_at' => now(),
                ]);

            // Arahkan seller ke halaman pembayaran Midtrans
            $this->redirect($result['redirect_url'], navigate: false);

        } catch (Throwable $e) {

            // Tandai pembayaran gagal dibuat
            DB::table('subscription_payments')
                ->where('id', $data['payment_id'])
                ->update([
                    'status' => 'failed',
                    'notes' => 'Gagal membuat transaksi Midtrans: ' . $e->getMessage(),
                    'updated_at' => now(),
                ]);

            $this->addError(
                'payment',
                'Gagal membuat transaksi pembayaran. Silakan coba kembali.'
            );
        }
    }

    public function render()
    {
        return $this->view([
            'plan' => $this->plan,
            'store' => $this->store,
            'owner' => $this->owner,
        ])->layout('layouts.user');
    }
};
?>


<div>
    {{-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius --}}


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
                    <a href="#" class="transition hover:text-brand-500">Langganan</a>
                    <span class="text-muted/40">/</span>
                    <span class="font-semibold text-ink-900">Checkout</span>
                </div>

                <div class="ml-auto flex items-center gap-2">
                    <a href="#" class="hidden items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-2 text-[12.5px] font-semibold transition hover:border-brand-500 hover:text-brand-500 sm:inline-flex">
                        ← Kembali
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

            {{-- heading --}}
            <div class="mb-5">
                <div class="flex items-center gap-2 text-[12px] font-semibold text-brand-500">
                    <a href="#" class="hover:text-brand-600">Pilih Paket</a>
                    <span class="text-muted/40">›</span>
                    <span class="text-muted">Checkout</span>
                </div>
                <h1 class="mt-1 text-xl font-extrabold tracking-tight sm:text-2xl">Konfirmasi Langganan</h1>
                <p class="mt-0.5 text-[13px] text-muted">Periksa detail paket dan selesaikan pembayaran untuk mengaktifkan langganan.</p>
            </div>

            {{-- ===================== GRID 2 COLUMN ===================== --}}
            <div class="grid gap-4 lg:grid-cols-[1fr_360px] xl:gap-6">

                {{-- ==================== LEFT: DETAIL & PAYMENT ==================== --}}
                <div class="min-w-0 space-y-4">

                    {{-- ========== CARD 1: INFO TOKO & USER ========== --}}
                    <section class="rounded-2xl border border-line bg-white">
                        <div class="border-b border-line px-4 py-3.5 sm:px-5">
                            <div class="flex items-center gap-2">
                                <span class="grid size-7 place-items-center rounded-lg bg-brand-50 text-sm text-brand-500">🏪</span>
                                <h2 class="text-[14px] font-bold">Informasi Toko & Pemilik</h2>
                            </div>
                        </div>
                        <div class="p-4 sm:p-5">
                            <div class="grid gap-3 sm:grid-cols-2">

                                {{-- toko --}}
                                <div class="rounded-xl border border-line bg-cream/30 p-3.5">
                                    <div class="mb-2 flex items-center justify-between">
                                        <span class="text-[10.5px] font-bold uppercase tracking-wide text-muted">Toko</span>
                                        <span class="rounded-full bg-mint/10 px-2 py-0.5 text-[9.5px] font-bold text-mint">TERVERIFIKASI</span>
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-400 text-[12px] font-bold text-white shadow-sm">RG</div>
                                        <div class="min-w-0">
                                           {{-- NAMA TOKO --}}
<div class="truncate text-[13.5px] font-bold text-ink-900">
    {{ $store->name }}
</div>

{{-- SLUG TOKO --}}
<div class="truncate font-mono text-[11px] text-muted">
    {{ url('/toko/' . $store->slug) }}
</div>
                                        </div>
                                    </div>
                                </div>

                                {{-- user --}}
                                <div class="rounded-xl border border-line bg-cream/30 p-3.5">
                                    <div class="mb-2 flex items-center justify-between">
                                        <span class="text-[10.5px] font-bold uppercase tracking-wide text-muted">Pemilik</span>
                                        <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[9.5px] font-bold text-brand-600">SELLER</span>
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid size-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-ink-800 to-ink-900 text-[11px] font-bold text-white">RA</div>
                                        <div class="min-w-0">
                                          {{-- NAMA PEMILIK --}}
<div class="truncate text-[13.5px] font-bold text-ink-900">
    {{ $owner->name }}
</div>

{{-- EMAIL --}}
<div class="truncate text-[11px] text-muted">
    {{ $owner->email }}
</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- meta tambahan --}}
                            <div class="mt-3 grid grid-cols-2 gap-2 text-[11.5px] sm:grid-cols-3">
                                <div class="rounded-lg border border-line bg-white px-3 py-2">
                                    <div class="text-[10px] font-semibold uppercase text-muted">WhatsApp</div>
                                    <div class="mt-0.5 truncate font-semibold">0812-3456-7890</div>
                                </div>
                                <div class="rounded-lg border border-line bg-white px-3 py-2">
                                    <div class="text-[10px] font-semibold uppercase text-muted">Kota</div>
                                    <div class="mt-0.5 truncate font-semibold">Jakarta Selatan</div>
                                </div>
                                <div class="rounded-lg border border-line bg-white px-3 py-2 col-span-2 sm:col-span-1">
                                    <div class="text-[10px] font-semibold uppercase text-muted">Bergabung</div>
                                    <div class="mt-0.5 truncate font-semibold">14 Mar 2023</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ========== CARD 2: DETAIL PAKET ========== --}}
                    <section class="overflow-hidden rounded-2xl border-2 border-brand-500 bg-white">
                        <div class="rounded-t-2xl bg-gradient-to-br from-brand-50 to-brand-100/40 px-4 py-3.5 sm:px-5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="grid size-7 place-items-center rounded-lg bg-brand-500 text-sm text-white shadow-[0_4px_10px_rgba(255,107,53,.35)]">🎁</span>
                                    <h2 class="text-[14px] font-bold">Paket yang Dipilih</h2>
                                </div>
                                <span class="hidden rounded-full bg-brand-500 px-2.5 py-0.5 text-[10px] font-bold text-white sm:inline-flex">⭐ REKOMENDASI</span>
                            </div>
                        </div>

                        <div class="p-4 sm:p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                <h3 class="text-lg font-extrabold tracking-tight sm:text-xl">
    {{ $plan->name }}
</h3>

<p class="mt-0.5 text-[12px] text-muted">
    {{ $plan->description }}
    · Aktif {{ $plan->duration_days }} hari
</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-extrabold text-brand-500 sm:text-xl">
    Rp {{ number_format($plan->price, 0, ',', '.') }}
</div>
                                    {{-- <div class="text-lg font-extrabold text-brand-500 sm:text-xl">Rp 40.000</div>
                                    <div class="text-[11px] text-muted line-through">Rp 45.000</div> --}}
                                </div>
                            </div>

                            {{-- divider --}}
                            <div class="my-4 border-t border-dashed border-line"></div>

                            {{-- fitur --}}
                            <div class="mb-2 text-[10.5px] font-bold uppercase tracking-wide text-muted">Yang kamu dapat</div>
                        <ul class="grid gap-2 text-[12.5px] sm:grid-cols-2">
    @foreach ($plan->features ?? [] as $feature)
        <li
            wire:key="checkout-feature-{{ $loop->index }}"
            class="flex items-start gap-2"
        >
            <span class="mt-0.5 grid size-4 shrink-0 place-items-center rounded-full bg-mint/15 text-[9px] font-bold text-mint">
                ✓
            </span>

            <span>{{ $feature }}</span>
        </li>
    @endforeach
</ul>

                            {{-- info penghematan --}}
                            <div class="mt-4 flex items-start gap-2 rounded-lg border border-mint/30 bg-mint/5 p-2.5 text-[11.5px] text-ink-800/90">
                                <span class="text-sm">💡</span>
                                <span>Kamu hemat <strong>Rp5.000</strong> dibanding bayar bulanan selama 3 bulan.</span>
                            </div>
                        </div>
                    </section>


                </div>

                {{-- ==================== RIGHT: SUMMARY (STICKY) ==================== --}}
                <aside class="lg:sticky lg:top-20 lg:self-start">
                    <div class="overflow-hidden rounded-2xl border border-line bg-white">

                        {{-- header --}}
                        <div class="border-b border-line bg-cream/50 px-4 py-3.5">
                            <h2 class="text-[14px] font-bold">Ringkasan Pembayaran</h2>
                            <p class="mt-0.5 text-[11px] text-muted">Cek sekali lagi sebelum konfirmasi</p>
                        </div>

                        {{-- item --}}
                        <div class="p-4 space-y-2.5 text-[12.5px]">

                            <div class="flex items-center justify-between gap-2">
                                <span class="text-muted">Paket</span>
                                <span class="font-semibold text-ink-900">{{ $plan->name }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-muted">Durasi</span>
                                <span class="font-semibold text-ink-900">{{ $plan->duration_days }} harii</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-muted">Metode bayar</span>
                                <span class="font-semibold text-ink-900">Transfer Bank</span>
                            </div>

                            <div class="my-1 border-t border-dashed border-line"></div>

                            <div class="flex items-center justify-between gap-2">
                                <span class="text-muted">Harga paket</span>
                                <span class="font-semibold text-ink-900">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-muted">Biaya admin</span>
                                <span class="font-semibold text-mint">Gratis</span>
                            </div>

                            <div class="my-1 border-t border-dashed border-line"></div>

                            <div class="flex items-center justify-between gap-2 rounded-lg bg-brand-50 px-3 py-2.5">
                                <span class="text-[12.5px] font-bold text-brand-600">Total</span>
                                <span class="text-lg font-extrabold text-brand-500">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex items-start gap-1.5 rounded-lg border border-mint/30 bg-mint/5 p-2 text-[10.5px] text-ink-800/90">
                                <span class="shrink-0">✓</span>
                                <span>Toko akan aktif otomatis <strong>1×24 jam</strong> setelah pembayaran diverifikasi.</span>
                            </div>
                        </div>

                        {{-- tombol aksi --}}
                        <div class="space-y-2 border-t border-line p-4">
                           <button
    type="button"
    wire:click="bayarSekarang"
    wire:loading.attr="disabled"
    wire:target="bayarSekarang"
    class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-500 py-3 text-[13px] font-bold text-white transition hover:bg-brand-600 disabled:opacity-60"
>
    <span wire:loading.remove wire:target="bayarSekarang">
        Bayar Sekarang →
    </span>

    <span wire:loading wire:target="bayarSekarang">
        Menghubungkan ke Midtrans...
    </span>
</button>
                            <a href="#" class="flex w-full items-center justify-center gap-2 rounded-lg border border-line bg-white py-2.5 text-[12.5px] font-semibold text-muted transition hover:border-brand-500 hover:text-brand-500">
                                Batal & Kembali
                            </a>
                        </div>
                    </div>
@error('payment')
    <p class="mt-2 text-sm text-red-500">
        {{ $message }}
    </p>
@enderror
                    {{-- bantuan mini --}}
                    <div class="mt-3 flex items-start gap-2 rounded-xl border border-line bg-cream p-3 text-[11px] text-muted">
                        <span class="shrink-0">💬</span>
                        <span>Butuh bantuan? <a href="#" class="font-semibold text-brand-500 hover:text-brand-600">Chat admin</a></span>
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
