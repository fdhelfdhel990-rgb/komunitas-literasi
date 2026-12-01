<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Super Admin utama
        $superAdmin = User::updateOrCreate(
            ['email' => 'fdhelfdhel990@gmail.com'],
            [
                'name' => 'Fadhel',
                'username' => 'fadhel',
                'password' => Hash::make('password123'),
                'role' => 'super-admin',
                'status' => 'approved',
                'privileges' => null,
            ]
        );

        // Sub Admin contoh
        User::updateOrCreate(
            ['email' => 'dullahmasdul@gmail.com'],
            [
                'name' => 'dullah',
                'username' => 'dullah',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'approved',
                'privileges' => ['dashboard', 'library', 'join-us', 'media-partners', 'settings'],
            ]
        );

        $this->call([
            BookSeeder::class,
            PublicationSeeder::class,
        ]);
    }
}
