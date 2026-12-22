<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('districts', function (Blueprint $table) {
        $table->foreignId('regency_id')
            ->after('id')
            ->constrained('regencies')
            ->cascadeOnDelete();
    });
}

public function down(): void
{
    Schema::table('districts', function (Blueprint $table) {
        $table->dropForeign(['regency_id']);
        $table->dropColumn('regency_id');
    });
}
};
