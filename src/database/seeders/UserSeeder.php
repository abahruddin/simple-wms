<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Ahmad',
                'email' => 'admin@thebathbox.co.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Bahruddin',
                'email' => 'staff@thebathbox.co.id',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
            ]
        ];

        foreach ($data as $user) {
            User::create($user);
        }
    }
}
