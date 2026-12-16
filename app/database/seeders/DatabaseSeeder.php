<?php

namespace Database\Seeders;

use App\Models\Kucing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin dan adopter contoh (password: password)
        User::create([
            'nama' => 'Marchya Aulia',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => 1,
        ]);

        User::create([
            'nama' => 'Natasya',
            'email' => 'natasya@example.com',
            'no_hp' => '081234567890',
            'alamat' => 'Buaran',
            'password' => Hash::make('password'),
            'role_id' => 2,
        ]);

        //data kucing
        Kucing::create([
            'nama' => 'Milo',
            'jenis_kelamin' => 'Jantan',
            'usia' => '± 2 tahun',
            'warna_bulu' => 'Abu-abu & putih',
            'lokasi' => 'Jakarta Timur',
            'kesehatan' => 'Sehat · Sudah obat cacing',
            'karakter' => 'Aktif, manja, suka makan',
            'cerita' => 'Milo ditemukan di sekitar pasar dan kini siap dicintai.',
            'foto' => 'Milo.jpeg',
        ]);

        Kucing::create([
            'nama' => 'Mimi',
            'jenis_kelamin' => 'Betina',
            'usia' => '± 2 tahun',
            'warna_bulu' => 'Abu-abu',
            'lokasi' => 'Jakarta Timur',
            'kesehatan' => 'Sehat · Sudah vaksin',
            'karakter' => 'Tenang dan penyayang',
            'cerita' => 'Mimi diselamatkan dari pinggir jalan dan sangat suka dipangku.',
            'foto' => 'Mimi.jpeg',
        ]);

        Kucing::create([
            'nama' => 'Chiki',
            'jenis_kelamin' => 'Jantan',
            'usia' => '± 5 tahun',
            'warna_bulu' => 'Putih',
            'lokasi' => 'Jakarta Timur',
            'kesehatan' => 'Sehat · Sudah obat cacing',
            'karakter' => 'Lincah dan suka bermain',
            'cerita' => 'Chiki ditemukan bersama saudaranya dan kini mencari rumah baru.',
            'foto' => 'chiki.jpeg',
        ]);
    }
}