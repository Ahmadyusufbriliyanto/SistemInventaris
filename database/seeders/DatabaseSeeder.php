<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@inventaris.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@inventaris.com'],
            [
                'name' => 'User Inventaris',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        $categories = ['Elektronik', 'Furnitur', 'ATK', 'Perlengkapan Kantor', 'Aksesoris'];

        foreach ($categories as $categoryName) {
            Category::firstOrCreate(['nama' => $categoryName]);
        }

        $items = [
            [
                'kode' => 'ITM-001',
                'nama' => 'Notebook ASUS VivoBook 14',
                'kategori' => 'Elektronik',
                'stok' => 10,
                'satuan' => 'unit',
                'keterangan' => 'Notebook ringan untuk mobilitas kerja, Ryzen 5 RAM 8GB SSD 256GB',
            ],
            [
                'kode' => 'ITM-002',
                'nama' => 'Meja Kantor Minimalis Walnut',
                'kategori' => 'Furnitur',
                'stok' => 6,
                'satuan' => 'unit',
                'keterangan' => 'Meja modern 100x50 cm finishing walnut dengan storage drawer',
            ],
            [
                'kode' => 'ITM-003',
                'nama' => 'Scanner Fujitsu fi-7160',
                'kategori' => 'Elektronik',
                'stok' => 4,
                'satuan' => 'unit',
                'keterangan' => 'Scanner dokumen ADF 60 ppm untuk digitalisasi arsip',
            ],
            [
                'kode' => 'ITM-004',
                'nama' => 'Tinta Refill Brother LC3219',
                'kategori' => 'ATK',
                'stok' => 48,
                'satuan' => 'set',
                'keterangan' => 'Tinta cartridge compatible Brother DCP-J5720DW lengkap CMYK',
            ],
            [
                'kode' => 'ITM-005',
                'nama' => 'Kursi Gaming Reclining DXR',
                'kategori' => 'Furnitur',
                'stok' => 12,
                'satuan' => 'unit',
                'keterangan' => 'Kursi gaming dengan fitur recline 180 derajat dan footrest',
            ],
            [
                'kode' => 'ITM-006',
                'nama' => 'Flip Chart Adjustable Stand',
                'kategori' => 'Perlengkapan Kantor',
                'stok' => 5,
                'satuan' => 'buah',
                'keterangan' => 'Papan flip chart mobile dengan stand stainless steel triple legs',
            ],
            [
                'kode' => 'ITM-007',
                'nama' => 'Keyboard Mechanical RGB Cherry',
                'kategori' => 'Aksesoris',
                'stok' => 18,
                'satuan' => 'buah',
                'keterangan' => 'Keyboard mekanik gaming RGB mechanical switches blue',
            ],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(['kode' => $item['kode']], $item);
        }
    }
}
