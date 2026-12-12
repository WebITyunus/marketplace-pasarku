<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->string('transaction_id')->nullable()->unique();
            $table->string('payment_type')->nullable();
            $table->text('snap_token')->nullable();
            $table->text('payment_url')->nullable();
            $table->json('midtrans_response')->nullable();
        });

        // Ubah status enum menjadi string agar lebih fleksibel.
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->string('status')->default('pending')->change();
        });

        // Konversi status lama.
        DB::table('subscription_payments')
            ->where('status', 'verified')
            ->update(['status' => 'paid']);
    }

    public function down(): void
    {
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->dropUnique(['transaction_id']);

            $table->dropColumn([
                'transaction_id',
                'payment_type',
                'snap_token',
                'payment_url',
                'midtrans_response',
            ]);

            $table->enum('status', [
                'pending',
                'verified',
                'rejected'
            ])->default('pending')->change();
        });

        DB::table('subscription_payments')
            ->where('status', 'paid')
            ->update(['status' => 'verified']);
    }
};
