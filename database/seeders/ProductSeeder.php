<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    DB::table('products')->insert([
        'name' => 'Laptop Lenovo Thinkpad',
        'description' => 'Laptop bisnis dengan performa tinggi',
        'price' => 12500000,
        'stock' => 10,
        'created_at' => now(),
        'updated_at' => now(),
]);

    }
}
