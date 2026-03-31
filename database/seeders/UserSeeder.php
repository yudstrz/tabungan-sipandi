<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin Sipandi',
            'email' => 'admin@sipandi.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Kasir Pos',
            'email' => 'kasir@sipandi.com',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
        ]);

        $ortuUser = \App\Models\User::create([
            'name' => 'Orang Tua A',
            'email' => 'ortu@sipandi.com',
            'password' => bcrypt('password123'),
            'role' => 'orang_tua',
            'nik' => '1234567890123456',
            'alamat' => 'Jakarta Barat',
        ]);

        // Tambah Data Anak Binaan Awal (Synthetic)
        $anak1 = \App\Models\AnakBinaan::create([
            'nama' => 'Anak Binaan 1',
            'nik' => '3210000000000001',
            'alamat' => 'Panti Asuhan Karawang',
            'saldo' => 500000.00,
        ]);

        \App\Models\AnakBinaan::create([
            'nama' => 'Rizky Ramadhan',
            'nik' => '3210000000000002',
            'alamat' => 'Jl. Merdeka No. 45',
            'saldo' => 125000.00,
        ]);

        \App\Models\AnakBinaan::create([
            'nama' => 'Sila Putri',
            'nik' => '3210000000000003',
            'alamat' => 'Desa Sukamaju Rt 01/02',
            'saldo' => 0,
        ]);

        // Hubungkan Ortu A ke Anak 1
        $ortuUser->children()->attach($anak1->id);

        // Tambah Data Barang Kantin Awal (Synthetic)
        \App\Models\Barang::create([
            'nama' => 'Susu Kotak Cokelat 200ml',
            'harga' => 5000.00,
            'stok' => 50,
            'gambar' => 'https://images.unsplash.com/photo-1563636619-e9143da7973b?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80',
        ]);

        \App\Models\Barang::create([
            'nama' => 'Roti Sobek Cokelat',
            'harga' => 8000.00,
            'stok' => 30,
            'gambar' => 'https://images.unsplash.com/photo-1598373182133-52452f7691ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80',
        ]);

        \App\Models\Barang::create([
            'nama' => 'Buku Tulis Sinar Dunia',
            'harga' => 4000.00,
            'stok' => 100,
            'gambar' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80',
        ]);
    }
}
