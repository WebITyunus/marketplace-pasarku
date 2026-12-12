<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();

            // Relasi User
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Relasi Store (nullable untuk individu)
            $table->foreignId('store_id')
                ->nullable()
                ->constrained('stores')
                ->nullOnDelete();

            // Relasi Category
            $table->foreignId('category_id')
                ->constrained('categories');

            // Relasi Brand (nullable)
            $table->foreignId('brand_id')
                ->nullable()
                ->constrained('brands')
                ->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');

            $table->string('condition')
                ->default('new');

            $table->decimal('price', 12, 2);

            $table->unsignedInteger('stock')
                ->default(0);

            $table->boolean('is_negotiable')
                ->default(false);

            $table->string('status')
                ->default('active');

            $table->timestamps();

            // Index
            $table->index(['category_id', 'status']);
            $table->index(['store_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index('brand_id');
            $table->index('condition');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
