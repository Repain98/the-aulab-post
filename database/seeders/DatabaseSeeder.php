<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Politica', 'Economia', 'Food & Drink', 'Sport', 'Intrattenimento', 'Tech'];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        $users = [
            ['name' => 'Luca', 'email' => 'luca5998@libero.it', 'is_admin' => true],
            ['name' => 'Base', 'email' => 'base@test.it'],
            ['name' => 'Writer', 'email' => 'writer@test.it', 'is_writer' => true],
            ['name' => 'Revisor', 'email' => 'revisor@test.it', 'is_revisor' => true],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'is_admin' => $user['is_admin'] ?? false,
                    'is_revisor' => $user['is_revisor'] ?? false,
                    'is_writer' => $user['is_writer'] ?? false,
                ]
            );
        }
    }
}
