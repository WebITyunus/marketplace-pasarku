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
        Schema::create('stores', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('name'); // VARCHAR(255)
            $table->string('slug')->unique(); // VARCHAR(255) UNIQUE
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp'); // VARCHAR(255)
            $table->text('address');
            $table->string('district'); // Kecamatan
            $table->string('city'); // Kabupaten/kota
            $table->string('province'); // Provinsi
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])
                ->default('pending');
            $table->enum('status', ['active', 'suspended', 'inactive'])
                ->default('inactive');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
