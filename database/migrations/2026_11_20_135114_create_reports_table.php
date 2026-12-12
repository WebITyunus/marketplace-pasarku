<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // User yang membuat laporan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Relasi polymorphic ke listing, store, dan lainnya
            $table->string('reportable_type');
            $table->unsignedBigInteger('reportable_id');

            $table->string('reason');
            $table->text('description')->nullable();

            $table->string('status')->default('pending');

            // Admin yang menangani laporan
            $table->foreignId('handled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('handled_at')->nullable();

            $table->timestamps();

            // Index
            $table->index(
                ['reportable_type', 'reportable_id'],
                'reports_reportable_index'
            );

            $table->index(['status', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
