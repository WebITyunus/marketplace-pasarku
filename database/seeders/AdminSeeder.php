<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user dengan ID 1
        $user = User::findOrFail(1);

        // Pastikan role admin tersedia
        $adminRole = Role::findByName('admin', 'web');

        // Jadikan user sebagai admin
        $user->syncRoles([$adminRole]);

    }
}
