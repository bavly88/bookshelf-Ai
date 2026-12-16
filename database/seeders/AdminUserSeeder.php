<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = config('services.admin.password');

        if (blank($password)) {
            return;
        }

        User::updateOrCreate(
            ['email' => 'bavlymousa22@gmail.com'],
            [
                'name' => 'Bavly Admin',
                'password' => Hash::make((string) $password),
                'is_admin' => true,
            ]
        );
    }
}