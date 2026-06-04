<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@makanan.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Pelanggan Demo',
            'email' => 'pelanggan@makanan.com',
            'password' => 'password',
            'role' => 'pelanggan',
        ]);

        User::factory(5)->create();

        $categories = [
            'Makanan Utama',
            'Minuman',
            'Snack',
            'Dessert',
        ];

        foreach ($categories as $nama) {
            Category::create(['nama_kategori' => $nama]);
        }

        $menus = [
            ['category_id' => 1, 'nama_menu' => 'Nasi Goreng Spesial', 'harga' => 25000, 'deskripsi' => 'Nasi goreng dengan telur, ayam, dan sayuran segar.', 'stok' => 50],
            ['category_id' => 1, 'nama_menu' => 'Mie Ayam', 'harga' => 18000, 'deskripsi' => 'Mie ayam dengan pangsit goreng dan kuah kaldu.', 'stok' => 40],
            ['category_id' => 1, 'nama_menu' => 'Ayam Bakar', 'harga' => 35000, 'deskripsi' => 'Ayam bakar bumbu kecap manis dengan sambal terasi.', 'stok' => 30],
            ['category_id' => 1, 'nama_menu' => 'Sate Ayam', 'harga' => 30000, 'deskripsi' => '10 tusuk sate ayam dengan bumbu kacang.', 'stok' => 35],
            ['category_id' => 2, 'nama_menu' => 'Es Teh Manis', 'harga' => 8000, 'deskripsi' => 'Es teh manis segar.', 'stok' => 100],
            ['category_id' => 2, 'nama_menu' => 'Jus Alpukat', 'harga' => 15000, 'deskripsi' => 'Jus alpukat dengan susu kental manis.', 'stok' => 50],
            ['category_id' => 2, 'nama_menu' => 'Kopi Susu', 'harga' => 12000, 'deskripsi' => 'Kopi susu gula aren.', 'stok' => 60],
            ['category_id' => 3, 'nama_menu' => 'Pisang Goreng', 'harga' => 10000, 'deskripsi' => 'Pisang goreng crispy 5 pcs.', 'stok' => 45],
            ['category_id' => 3, 'nama_menu' => 'Tahu Isi', 'harga' => 12000, 'deskripsi' => 'Tahu isi sayuran dengan sambal kacang.', 'stok' => 40],
            ['category_id' => 4, 'nama_menu' => 'Es Krim Vanilla', 'harga' => 15000, 'deskripsi' => 'Es krim vanilla premium 2 scoop.', 'stok' => 30],
            ['category_id' => 4, 'nama_menu' => 'Pudding Coklat', 'harga' => 12000, 'deskripsi' => 'Pudding coklat dengan vla vanilla.', 'stok' => 25],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
