<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('menus')->exists()) {
            return;
        }
        DB::table('menus')->insert([
            [
                'nama_menu' => 'Espresso',
                'kategori' => 'Coffee',
                'harga' => 18000,
                'deskripsi' => 'Kopi pekat dengan aroma dan rasa yang kuat.',
                'ukuran' => 'Single Shot',
                'status' => 'Tersedia',
                'gambar' => 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=600',
            ],
            [
                'nama_menu' => 'Americano',
                'kategori' => 'Coffee',
                'harga' => 22000,
                'deskripsi' => 'Espresso dengan tambahan air panas.',
                'ukuran' => 'Regular',
                'status' => 'Tersedia',
                'gambar' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600',
            ],
            [
                'nama_menu' => 'Cappuccino',
                'kategori' => 'Coffee',
                'harga' => 28000,
                'deskripsi' => 'Perpaduan espresso, susu, dan foam lembut.',
                'ukuran' => 'Regular',
                'status' => 'Tersedia',
                'gambar' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=600',
            ],
            [
                'nama_menu' => 'Cafe Latte',
                'kategori' => 'Coffee',
                'harga' => 28000,
                'deskripsi' => 'Espresso dengan susu creamy dan lembut.',
                'ukuran' => 'Regular',
                'status' => 'Tersedia',
                'gambar' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600',
            ],
            [
                'nama_menu' => 'Caramel Macchiato',
                'kategori' => 'Coffee',
                'harga' => 32000,
                'deskripsi' => 'Kopi susu dengan rasa manis karamel.',
                'ukuran' => 'Regular',
                'status' => 'Tersedia',
                'gambar' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600',
            ],
            [
                'nama_menu' => 'Mocha',
                'kategori' => 'Coffee',
                'harga' => 30000,
                'deskripsi' => 'Kombinasi espresso, cokelat, dan susu.',
                'ukuran' => 'Regular',
                'status' => 'Tersedia',
                'gambar' => 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?w=600',
            ],
            [
                'nama_menu' => 'Vanilla Latte',
                'kategori' => 'Coffee',
                'harga' => 30000,
                'deskripsi' => 'Latte lembut dengan aroma vanila.',
                'ukuran' => 'Regular',
                'status' => 'Tersedia',
                'gambar' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?w=600',
            ],
            [
                'nama_menu' => 'Cold Brew',
                'kategori' => 'Coffee',
                'harga' => 26000,
                'deskripsi' => 'Kopi seduh dingin dengan rasa yang halus.',
                'ukuran' => 'Regular',
                'status' => 'Tersedia',
                'gambar' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600',
            ],
            [
                'nama_menu' => 'Matcha Latte',
                'kategori' => 'Non-Coffee',
                'harga' => 28000,
                'deskripsi' => 'Matcha dengan susu yang creamy.',
                'ukuran' => 'Regular',
                'status' => 'Tersedia',
                'gambar' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=600',
            ],
            [
                'nama_menu' => 'Chocolate Latte',
                'kategori' => 'Non-Coffee',
                'harga' => 27000,
                'deskripsi' => 'Minuman cokelat dengan susu lembut.',
                'ukuran' => 'Regular',
                'status' => 'Tersedia',
                'gambar' => '/images/chocolate-latte.jpg',
            ],
        ]);
    }
}
