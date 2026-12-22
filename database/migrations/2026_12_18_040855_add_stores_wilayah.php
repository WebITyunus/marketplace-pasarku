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
        Schema::table('stores',function (Blueprint $table){
        $table->foreignId('district_id')->nullable()->after('id')->constrained('districts')->nullOnDelete();
        $table->foreignId('villages_id')->nullable()->after('id')->constrained('villages')->nullOnDelete();
        $table->foreignId('regencies_id')->nullable()->after('id')->constrained('regencies')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
