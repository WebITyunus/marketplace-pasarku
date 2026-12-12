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
        Schema::create('settings', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->string('key')->unique(); // Nama pengaturan unik (misal: 'default_trial_days')
            $table->text('value')->nullable(); // Nilai pengaturan (disimpan sebagai teks/JSON)
            $table->string('group')->default('general'); // Kelompok pengaturan (misal: 'general', 'subscription', 'moderation')
            $table->string('type')->default('string'); // Tipe nilai (misal: 'string', 'integer', 'boolean', 'json')
            $table->timestamps(); // created_at & updated_at

            $table->index('group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
