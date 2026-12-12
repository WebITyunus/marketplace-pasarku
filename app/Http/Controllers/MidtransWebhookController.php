<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $notification = $request->all();

        $orderId = $notification['order_id'] ?? null;
        $statusCode = $notification['status_code'] ?? null;
        $grossAmount = $notification['gross_amount'] ?? null;
        $signature = $notification['signature_key'] ?? null;

        // Pastikan data notifikasi lengkap
        if (!$orderId || !$statusCode || !$grossAmount || !$signature) {
            return response()->json([
                'message' => 'Invalid notification data',
            ], 400);
        }

        // Verifikasi signature menggunakan Server Key
$signatureKey = config('services.midtrans.signature_key');

$expectedSignature = hash(
    'sha512',
    $orderId . $statusCode . $grossAmount . $signatureKey
);

        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('Midtrans invalid signature', [
                'order_id' => $orderId,
            ]);

            return response()->json([
                'message' => 'Invalid signature',
            ], 403);
        }

        try {
            DB::transaction(function () use ($notification, $orderId, $grossAmount) {

                $payment = DB::table('subscription_payments')
                    ->where('invoice_number', $orderId)
                    ->lockForUpdate()
                    ->first();

if (!$payment) {
    Log::warning('Midtrans notification received for unknown order', [
        'order_id' => $orderId,
    ]);

    return;
}

                // Pastikan nominal sama dengan transaksi
                if (bccomp(
                    (string) $payment->amount,
                    (string) $grossAmount,
                    2
                ) !== 0) {
                    throw new \RuntimeException('Payment amount mismatch');
                }

                $status = $notification['transaction_status'];
                $fraudStatus = $notification['fraud_status'] ?? null;

                $paymentUpdate = [
                    'status' => $status,
                    'transaction_id' => $notification['transaction_id'] ?? null,
                    'payment_type' => $notification['payment_type'] ?? null,
                    'midtrans_response' => json_encode($notification),
                    'updated_at' => now(),
                ];

                // Jika pembayaran sudah sukses, jangan proses ulang
                if (in_array($payment->status, ['settlement', 'capture'])) {
                    return;
                }

                DB::table('subscription_payments')
                    ->where('id', $payment->id)
                    ->update($paymentUpdate);

                // Pembayaran berhasil
                $isSuccess = $status === 'settlement'
                    || ($status === 'capture' && $fraudStatus === 'accept');

                if ($isSuccess) {

                    $subscription = DB::table('store_subscriptions')
                        ->where('id', $payment->store_subscription_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$subscription || $subscription->status !== 'pending') {
                        return;
                    }

                    $plan = DB::table('subscription_plans')
                        ->where('id', $subscription->subscription_plan_id)
                        ->first();

                    if (!$plan) {
                        throw new \RuntimeException('Subscription plan not found');
                    }

                    $startsAt = now();

                    DB::table('store_subscriptions')
                        ->where('id', $subscription->id)
                        ->update([
                            'status' => 'active',
                            'starts_at' => $startsAt,
                            'ends_at' => $startsAt->copy()->addDays($plan->duration_days),
                            'updated_at' => now(),
                        ]);
                }
            });

            return response()->json([
                'message' => 'Notification processed',
            ], 200);

        } catch (\Throwable $e) {

            Log::error('Midtrans webhook error', [
                'order_id' => $orderId,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Notification processing failed',
            ], 500);
        }
    }
}
