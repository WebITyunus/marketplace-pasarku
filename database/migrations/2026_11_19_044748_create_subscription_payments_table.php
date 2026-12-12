<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subscription_payments', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->foreignId('store_subscription_id')
                ->constrained('store_subscriptions')
                ->cascadeOnDelete();
            $table->string('invoice_number')->unique(); // VARCHAR(255) UNIQUE
            $table->decimal('amount', 12, 2); // DECIMAL(12,2)
            $table->string('payment_method'); // VARCHAR(255)
            $table->string('proof_path')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])
                ->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps(); // created_at & updated_at

            $table->index(['store_subscription_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_payments');
    }
};
