<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pustakawan
        User::updateOrCreate(
            ['email' => 'pustakawan@kampus.ac.id'],
            [
                'name' => 'Eukharistia Manurung',
                'password' => Hash::make('12345678'),
                'role' => 'pustakawan'
            ]
        );

        // Anggota
        User::updateOrCreate(
            ['email' => 'anggota@gmail.com'],
            [
                'name' => 'Anggota Perpustakaan',
                'password' => Hash::make('123456'),
                'role' => 'anggota'
            ]
        );

        // Admin Produk
        User::updateOrCreate(
            ['email' => 'adminproduk@gmail.com'],
            [
                'name' => 'Admin Produk',
                'password' => Hash::make('admin123'),
                'role' => 'admin_produk'
            ]
        );

        // Customer Produk
        User::updateOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'Customer Produk',
                'password' => Hash::make('customer123'),
                'role' => 'customer_produk'
            ]
        );
    }
}