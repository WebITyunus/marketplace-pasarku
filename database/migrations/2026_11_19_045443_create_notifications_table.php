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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary(); // UUID Primary Key
            $table->string('type'); // Class notifikasi
            $table->morphs('notifiable'); // notifiable_type (VARCHAR) & notifiable_id (BIGINT UNSIGNED) + index
            $table->text('data'); // Payload JSON/teks notifikasi
            $table->timestamp('read_at')->nullable();
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
