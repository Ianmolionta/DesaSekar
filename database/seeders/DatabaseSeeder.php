<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADMIN DEFAULT (TANPA REGISTER)
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'admin@desa.id'],
            [
                'name' => 'Admin Desa',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | USER CONTOH (OPSIONAL / BOLEH DIHAPUS)
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'user@desa.id'],
            [
                'name' => 'User Desa',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );
    }
}
