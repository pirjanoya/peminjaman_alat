<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        DB::table('pengguna')->insert([
            'nama' => 'Administrator',
            'email' => 'admin@peminjaman.com',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create staff user
        DB::table('pengguna')->insert([
            'nama' => 'Staff Peminjaman',
            'email' => 'petugas@peminjaman.com',
            'username' => 'petugas',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create regular users
        DB::table('pengguna')->insert([
            'nama' => 'Pirja Noya',
            'email' => 'pirja@peminjaman.com',
            'username' => 'pirja',
            'password' => Hash::make('password'),
            'role' => 'peminjam',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

       
    }
}
