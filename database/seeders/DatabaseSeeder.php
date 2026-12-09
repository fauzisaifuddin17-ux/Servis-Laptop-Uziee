<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produk;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Servis',
            'email'    => 'admin@servis.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Fauzi',
            'email'    => 'fauzi@email.test',
            'password' => Hash::make('password'),
            'role'     => 'customer',
            'no_hp'    => '081234567890',
            'alamat'   => 'Purwakarta, Jawa Barat',
        ]);

        Produk::create([
            'nama_produk'   => 'SSD 256 GB',
            'deskripsi'     => 'SSD SATA III 256 GB untuk upgrade kecepatan laptop.',
            'harga'         => 500000,
            'stok'          => 10,
            'status_produk' => 'aktif',
        ]);

        Produk::create([
            'nama_produk'   => 'RAM DDR4 8 GB',
            'deskripsi'     => 'RAM SODIMM DDR4 8 GB 3200MHz.',
            'harga'         => 350000,
            'stok'          => 15,
            'status_produk' => 'aktif',
        ]);

        Produk::create([
            'nama_produk'   => 'HDD 1 TB',
            'deskripsi'     => 'Harddisk internal laptop 2.5 inch kapasitas 1 TB.',
            'harga'         => 650000,
            'stok'          => 8,
            'status_produk' => 'aktif',
        ]);

        Produk::create([
            'nama_produk'   => 'Charger Laptop',
            'deskripsi'     => 'Adaptor charger laptop universal 65W.',
            'harga'         => 200000,
            'stok'          => 12,
            'status_produk' => 'aktif',
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
