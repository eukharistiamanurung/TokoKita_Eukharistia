<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'anggota@kampus.ac.id'],
            [
                'name' => 'Anggota Perpustakaan',
                'email' => 'anggota@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'anggota'
            ]
        );
    }
}