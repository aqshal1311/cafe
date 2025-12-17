<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CafeMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('menus')->insert([
            [
                'nama' => 'Cappuccino',
                'harga' => 25000,
                'kategori' => 'Minuman Panas',
                'deskripsi' => 'Kopi dengan susu steamed',
            ],
            [
                'nama' => 'Iced Latte',
                'harga' => 28000,
                'kategori' => 'Minuman Dingin',
                'deskripsi' => 'Espresso dengan susu dingin',
            ],
            [
                'nama' => 'Brownies',
                'harga' => 18000,
                'kategori' => 'Dessert',
                'deskripsi' => 'Brownies coklat lembut',
            ],
            [
                'nama' => 'French Fries',
                'harga' => 15000,
                'kategori' => 'Snack',
                'deskripsi' => 'Kentang goreng renyah',
            ],
        ]);
    }

}
