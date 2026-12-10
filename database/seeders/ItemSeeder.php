<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Str;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $kategori = [];
    foreach (['Tenda', 'Carrier & Daypack', 'Sleeping Bag & Matras', 'Alat Masak', 'Penerangan'] as $nama) {
        $kategori[$nama] = Category::firstOrCreate(
            ['slug' => Str::slug($nama)],
            ['nama' => $nama]
        );
    }

    $data = [
        ['Tenda', 'Tenda Dome 4 Orang', 50000, 100000, 6],
        ['Tenda', 'Tenda Dome 2 Orang', 35000, 75000, 8],
        ['Carrier & Daypack', 'Carrier 60L', 30000, 75000, 5],
        ['Carrier & Daypack', 'Daypack 25L', 15000, 50000, 7],
        ['Sleeping Bag & Matras', 'Sleeping Bag', 15000, 50000, 2],
        ['Sleeping Bag & Matras', 'Matras Gulung', 8000, 25000, 10],
        ['Alat Masak', 'Kompor & Nesting', 20000, 50000, 4],
        ['Penerangan', 'Headlamp', 10000, 30000, 0],
    ];

    foreach ($data as [$kat, $nama, $harga, $deposit, $stok]) {
        Item::firstOrCreate(
            ['nama' => $nama],
            [
                'category_id'    => $kategori[$kat]->id,
                'harga_per_hari' => $harga,
                'deposit'        => $deposit,
                'total_stok'     => $stok,
            ]
        );
    }
}
}
