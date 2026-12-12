<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    /**
     * Konfigurasi Midtrans.
     */
    private function configure(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');

        Config::$isProduction = config('services.midtrans.is_production');

        Config::$isSanitized = true;

        Config::$is3ds = true;
    }

    /**
     * Membuat transaksi pembayaran Snap.
     */
    public function createTransaction(array $params): array
    {
        $this->configure();

        $transaction = Snap::createTransaction($params);

        return [
            'token' => $transaction->token,
            'redirect_url' => $transaction->redirect_url,
        ];
    }
}
