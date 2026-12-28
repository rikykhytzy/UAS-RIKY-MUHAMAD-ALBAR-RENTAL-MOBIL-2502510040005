<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

public function run(): void
{
    User::create([
        'nama' => 'Admin Petugas',
        'email' => 'admin@rental.com',
        'password' => Hash::make('password123'),
        'keterangan' => 'Petugas Utama',
    ]);
}